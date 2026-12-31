<?php

namespace App\Http\Controllers;

use App\Models\GreetingCard;
use App\Models\GreetingCardReply;
use App\Rules\PlainWords;
use App\Services\CardAlerts;
use App\Services\GreetingCards;
use App\Services\SecurityAlerts;
use App\Support\CardCover;
use App\Support\Pii;
use App\Support\ToolAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;

class GreetingCardController extends Controller
{
    public const REPORT_REASONS = ['scam' => 'It asks for money, an OTP or a password', 'abuse' => 'It is hurtful or threatening', 'photo' => 'It uses a photo without permission', 'other' => 'Something else'];

    public function __construct(private GreetingCards $cards)
    {
    }

    public function index(Request $request)
    {
        $this->cards->refresh($request);

        return view('cards.index', ['card' => null, 'mine' => $this->cards->mine($request), 'year' => GreetingCards::newYear()]);
    }

    public function store(Request $request)
    {
        if (!ToolAccess::open()) {
            return $request->expectsJson() ? response()->json(['redirect' => ToolAccess::signInUrl()], 403) : redirect(ToolAccess::signInUrl());
        }
        $this->cards->prepare($request);
        $card = $this->cards->create($request, $request->validate($this->cards->rules(), $this->cards->messages()));

        return $this->finished($request, $card);
    }

    public function edit(Request $request, string $slug)
    {
        return view('cards.index', ['card' => $this->owned($request, $slug), 'mine' => collect(), 'year' => GreetingCards::newYear()]);
    }

    public function update(Request $request, string $slug)
    {
        $card = $this->owned($request, $slug);
        $this->cards->prepare($request);
        $this->cards->update($request, $card, $request->validate($this->cards->rules(), $this->cards->messages()));

        return $this->finished($request, $card);
    }

    /** What the sender sees after making a card: ways to send it, whether it was opened, and replies. */
    public function share(Request $request, string $slug)
    {
        $card = $this->owned($request, $slug)->load('replies');
        $this->cards->refresh($request);
        $fresh = $this->seen($card);

        return view('cards.share', ['card' => $card, 'fresh' => $fresh, 'alerts' => CardAlerts::address($card)]);
    }

    /** Asked for by the sender's page every few seconds, so a reaction shows up while they watch. */
    public function activity(Request $request, string $slug)
    {
        $card = $this->owned($request, $slug)->load('replies');
        $fresh = $this->seen($card);

        Cache::put(CardAlerts::watching($card), true, 40);

        return response()->json(['opens' => $card->opens, 'fresh' => $fresh, 'html' => view('cards.answers-list', ['card' => $card])->render()])->header('Cache-Control', 'private, no-store');
    }

    public function alerts(Request $request, string $slug)
    {
        $card = $this->owned($request, $slug);
        $data = $request->validate(['email' => ['nullable', 'string', 'email:rfc', 'max:190']], ['email.email' => 'That email address does not look right.']);
        $email = $data['email'] ?? null;
        $this->quietly($card, ['alert_email' => $email === $card->user?->email ? null : $email, 'alerts_off' => !$email]);

        return $request->expectsJson() ? response()->json(['email' => CardAlerts::address($card)]) : back()->with('success', $email ? 'Done. We will email you when someone answers.' : 'Emails about this card are off.');
    }

    /** Opened from an alert email, on any device and without signing in: the answers and nothing else. */
    public function answers(string $slug)
    {
        $card = GreetingCard::live()->where('slug', $slug)->with('replies')->first();
        if (!$card) {
            return response()->view('cards.gone', [], 404);
        }
        $this->seen($card);

        return view('cards.answers', ['card' => $card, 'on' => CardAlerts::address($card) !== null, 'stop' => URL::signedRoute('cards.quiet', $card->slug, null, false)]);
    }

    public function quiet(string $slug)
    {
        $this->quietly(GreetingCard::where('slug', $slug)->firstOrFail(), ['alerts_off' => true, 'alert_email' => null]);

        return back()->with('success', 'Emails about this card are off.');
    }

    /** Marks the answers as read and returns how many were new. */
    private function seen(GreetingCard $card): int
    {
        $fresh = $card->replies->filter(fn ($reply) => !$card->replies_seen_at || $reply->updated_at->gt($card->replies_seen_at))->count();
        if ($fresh) {
            $this->quietly($card, ['replies_seen_at' => $card->replies->max('updated_at')]);
        }

        return $fresh;
    }

    /** Saves without touching updated_at, which names the version of the cover picture. */
    private function quietly(GreetingCard $card, array $changes): void
    {
        GreetingCard::withoutTimestamps(fn () => $card->fill($changes)->save());
    }

    public function copy(Request $request, string $slug)
    {
        $card = $this->owned($request, $slug);
        $request->merge(['to_name' => PlainWords::clean(is_string($request->input('to_name')) ? $request->input('to_name') : '')]);
        $data = $request->validate(['to_name' => $this->cards->rules()['to_name']], $this->cards->messages());
        $copy = $this->cards->copy($request, $card, $data['to_name']);

        return $this->finished($request, $copy);
    }

    public function destroy(Request $request, string $slug)
    {
        $this->owned($request, $slug)->delete();

        return redirect()->route('cards.index')->with('success', 'Card removed. Its link no longer works.');
    }

    public function show(Request $request, string $slug)
    {
        $card = GreetingCard::live()->where('slug', $slug)->first();
        if (!$card) {
            return response()->view('cards.gone', [], 404);
        }

        return view('cards.show', ['card' => $card, 'mine' => $this->cards->owns($request, $card)]);
    }

    public function cover(string $slug)
    {
        $card = GreetingCard::live()->where('slug', $slug)->firstOrFail();

        return response(CardCover::render($card), 200, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'public, max-age=86400']);
    }

    public function media(Request $request, string $slug, string $kind)
    {
        $card = GreetingCard::live()->where('slug', $slug)->firstOrFail();
        abort_if($card->sealed() && !$this->cards->owns($request, $card), 404);
        $file = $kind === 'photo' ? $card->photo_path : $card->voice_path;
        abort_unless($file && is_file(GreetingCards::path($file)), 404);

        return response()->file(GreetingCards::path($file), ['Content-Type' => $kind === 'photo' ? 'image/jpeg' : 'audio/wav', 'Cache-Control' => 'private, max-age=86400']);
    }

    /** Sent by the page when someone taps the envelope, so link previews and crawlers are never counted. */
    public function opened(Request $request, string $slug)
    {
        $card = $this->openable($slug);
        $seen = (array) $request->session()->get('cards_opened', []);
        if (!$this->cards->owns($request, $card) && !in_array($card->id, $seen, true)) {
            $request->session()->put('cards_opened', array_slice([$card->id, ...$seen], 0, 100));
            GreetingCard::withoutTimestamps(fn () => GreetingCard::whereKey($card->id)->update(['opens' => DB::raw('opens + 1'), 'first_opened_at' => $card->first_opened_at ?? now()]));
        }

        return response()->noContent();
    }

    public function reply(Request $request, string $slug, CardAlerts $alerts)
    {
        $card = $this->openable($slug);
        $request->merge(['note' => is_string($request->input('note')) ? PlainWords::clean($request->input('note'), lines: true) ?: null : null]);
        $data = $request->validate([
            'reaction' => ['required', Rule::in(array_keys(GreetingCardReply::REACTIONS))],
            'note' => ['nullable', 'string', 'max:' . config('cards.limits.note'), new PlainWords()],
        ]);
        if (!$this->cards->owns($request, $card)) {
            // One reply per person; sending another replaces it.
            $who = ['greeting_card_id' => $card->id, 'visitor' => GreetingCards::visitor($request)];
            $before = GreetingCardReply::where($who)->first();
            // Changing the reaction alone keeps the words that were already sent.
            $reply = GreetingCardReply::updateOrCreate($who, ['reaction' => $data['reaction'], 'note' => $data['note'] ?? $before?->note]);
            if (!$before || ($reply->note && $reply->note !== $before->note)) {
                $alerts->later($reply);
            }
        }

        return response()->noContent();
    }

    public function report(Request $request, string $slug, SecurityAlerts $alerts)
    {
        $data = $request->validate(['reason' => ['required', Rule::in(array_keys(self::REPORT_REASONS))], 'details' => ['nullable', 'string', 'max:500']]);
        if ($card = GreetingCard::live()->where('slug', $slug)->first()) {
            $added = DB::table('greeting_card_reports')->insertOrIgnore($data + ['details' => null, 'greeting_card_id' => $card->id, 'ip_index' => Pii::ip($request->ip()), 'created_at' => now()]);
            if ($added) {
                $total = $card->reports()->count();
                $alerts->raise('card_report', $total >= 3 || $data['reason'] === 'scam' ? 'high' : 'medium', "Greeting card /cards/{$card->slug} was reported", [self::REPORT_REASONS[$data['reason']]], userId: $card->user_id);
            }
        }

        return $request->expectsJson() ? response()->noContent() : back()->with('success', 'Thank you. A person will look at this card.');
    }

    private function finished(Request $request, GreetingCard $card)
    {
        return $request->expectsJson()
            ? response()->json(['redirect' => route('cards.share', $card->slug), 'url' => $card->url(), 'to' => $card->to_name, 'text' => $card->shareText()])
            : redirect()->route('cards.share', $card->slug);
    }

    private function owned(Request $request, string $slug): GreetingCard
    {
        $card = GreetingCard::live()->where('slug', $slug)->firstOrFail();
        abort_unless($this->cards->owns($request, $card), 404);

        return $card;
    }

    private function openable(string $slug): GreetingCard
    {
        $card = GreetingCard::live()->where('slug', $slug)->firstOrFail();
        abort_if($card->sealed(), 404);

        return $card;
    }
}
