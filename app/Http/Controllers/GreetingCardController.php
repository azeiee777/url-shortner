<?php

namespace App\Http\Controllers;

use App\Models\GreetingCard;
use App\Models\GreetingCardReply;
use App\Rules\PlainWords;
use App\Services\GreetingCards;
use App\Services\SecurityAlerts;
use App\Support\CardCover;
use App\Support\Pii;
use App\Support\ToolAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GreetingCardController extends Controller
{
    public const REPORT_REASONS = ['scam' => 'It asks for money, an OTP or a password', 'abuse' => 'It is hurtful or threatening', 'photo' => 'It uses a photo without permission', 'other' => 'Something else'];

    public function __construct(private GreetingCards $cards)
    {
    }

    public function index(Request $request)
    {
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
        return view('cards.share', ['card' => $this->owned($request, $slug)->load('replies')]);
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

    public function reply(Request $request, string $slug)
    {
        $card = $this->openable($slug);
        $request->merge(['note' => is_string($request->input('note')) ? PlainWords::clean($request->input('note'), lines: true) ?: null : null]);
        $data = $request->validate([
            'reaction' => ['required', Rule::in(array_keys(GreetingCardReply::REACTIONS))],
            'note' => ['nullable', 'string', 'max:' . config('cards.limits.note'), new PlainWords()],
        ]);
        if (!$this->cards->owns($request, $card)) {
            // One reply per person; sending another replaces it.
            GreetingCardReply::updateOrCreate(['greeting_card_id' => $card->id, 'visitor' => GreetingCards::visitor($request)], $data);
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
