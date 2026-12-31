<?php

namespace App\Services;

use App\Models\GreetingCard;
use App\Models\GreetingCardReply;
use App\Models\User;
use App\Rules\PlainWords;
use App\Support\Asset;
use App\Support\Pii;
use App\Support\SafeImage;
use App\Support\ToolAccess;
use App\Support\VoiceNote;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Greeting cards. Anyone may write one, because a card is worth most when it can be sent straight away.
 * Photos and voice notes need an account, so there is always someone answerable for an upload.
 */
class GreetingCards
{
    private const SESSION = 'greeting_cards';

    /** Sessions end after two hours, but people come back for replies for weeks. The cookie is encrypted, so it cannot be forged. */
    private const COOKIE = 'my_cards';

    public function rules(): array
    {
        $limits = config('cards.limits');

        return [
            'to_name' => ['required', 'string', 'max:' . $limits['name'], new PlainWords()],
            'from_name' => ['required', 'string', 'max:' . $limits['name'], new PlainWords()],
            'headline' => ['required', 'string', 'max:' . $limits['headline'], new PlainWords()],
            'message' => ['required', 'string', 'max:' . $limits['message'], new PlainWords()],
            'occasion' => ['required', Rule::in(array_keys(config('cards.occasions')))],
            'scene' => ['required', Rule::in(array_keys(config('cards.scenes')))],
            'music' => ['required', Rule::in(array_keys(config('cards.music')))],
            'lettering' => ['required', Rule::in(array_keys(config('cards.lettering')))],
            'colour' => ['nullable', Rule::in(['match', ...array_keys(config('cards.colours'))])],
            'opens_at' => ['nullable', 'date', 'before:+400 days'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:8192', 'dimensions:max_width=6000,max_height=6000'],
            'voice' => ['nullable', 'file', 'max:' . (int) ceil(($limits['voice_seconds'] + 1) * VoiceNote::RATE * 2 / 1024)],
            'remove_photo' => ['nullable', 'boolean'],
            'remove_voice' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'to_name.required' => 'Who is this card for?', 'from_name.required' => 'Add your name, so they know who sent it.',
            'headline.required' => 'Add a greeting, such as “Happy New Year”.', 'message.required' => 'Write a few words, or pick one of our wishes.',
            'opens_at.before' => 'Choose a date within the next year.', 'photo.max' => 'That photo is over 8 MB. Try a smaller one.',
            'photo.dimensions' => 'That photo is too large. Try one under 6000 pixels wide.', 'voice.max' => 'That voice note is too long.',
        ];
    }

    /** Tidy text first, so limits apply to what people will actually see. */
    public function prepare(Request $request): void
    {
        foreach (['to_name', 'from_name', 'headline'] as $field) {
            $request->merge([$field => is_string($request->input($field)) ? PlainWords::clean($request->input($field)) : null]);
        }
        $request->merge(['message' => is_string($request->input('message')) ? PlainWords::clean($request->input('message'), lines: true) : null]);
    }

    public function create(Request $request, array $data): GreetingCard
    {
        $this->spend($request);
        $card = new GreetingCard(['slug' => $this->slug()] + $this->ownership($request));
        $this->fill($card, $request, $data)->save();
        $this->remember($request, $card);

        return $card;
    }

    public function update(Request $request, GreetingCard $card, array $data): GreetingCard
    {
        $before = $card->only(['photo_path', 'voice_path']);
        $this->fill($card, $request, $data)->save();
        foreach ($before as $column => $path) {
            // A copy made for someone else may still be using the old file.
            if ($path && $path !== $card->$column && !GreetingCard::withTrashed()->where($column, $path)->exists()) {
                File::delete(self::path($path));
            }
        }

        return $card;
    }

    /** The same card for another person. */
    public function copy(Request $request, GreetingCard $card, string $name): GreetingCard
    {
        $this->spend($request);
        $copy = $card->replicate(['slug', 'opens', 'first_opened_at', 'blocked_at', 'deleted_at', 'replies_seen_at']);
        $copy->fill(['slug' => $this->slug(), 'to_name' => $name] + $this->ownership($request))->save();
        $this->remember($request, $copy);

        return $copy;
    }

    public function owns(Request $request, GreetingCard $card): bool
    {
        return ($request->user() && (int) $card->user_id === (int) $request->user()->id)
            || ($card->user_id === null && in_array($card->id, $this->remembered($request), true));
    }

    /** @return list<int> Cards this browser made without an account. */
    private function remembered(Request $request): array
    {
        $kept = json_decode((string) $request->cookie(self::COOKIE), true);

        return array_slice(array_values(array_unique(array_map('intval', [...(array) $request->session()->get(self::SESSION, []), ...(is_array($kept) ? $kept : [])]))), 0, 60);
    }

    /** Extends the memory whenever someone comes back to their cards. */
    public function refresh(Request $request): void
    {
        if (!$request->user() && ($ids = $this->remembered($request))) {
            $request->session()->put(self::SESSION, $ids);
            Cookie::queue(self::COOKIE, json_encode($ids), 60 * 24 * 180);
        }
    }

    /** Answers that arrived since the owner last looked, for the badge in the menu. */
    public function unseen(Request $request): int
    {
        $ids = $request->user() ? [] : $this->remembered($request);
        if (!$request->user() && !$ids) {
            return 0;
        }

        return GreetingCardReply::query()->join('greeting_cards as c', 'c.id', '=', 'greeting_card_replies.greeting_card_id')
            ->where(fn ($query) => $request->user() ? $query->where('c.user_id', $request->user()->id) : $query->whereIn('c.id', $ids)->whereNull('c.user_id'))
            ->whereNull('c.deleted_at')->whereNull('c.blocked_at')
            ->where(fn ($query) => $query->whereNull('c.replies_seen_at')->orWhereColumn('greeting_card_replies.updated_at', '>', 'c.replies_seen_at'))->count();
    }

    public function mine(Request $request, int $limit = 24): Collection
    {
        $ids = $this->remembered($request);
        if (!$request->user() && !$ids) {
            return collect();
        }

        return GreetingCard::withCount(['replies', 'replies as fresh_count' => fn ($query) => $query->where(fn ($query) => $query->whereNull('greeting_cards.replies_seen_at')->orWhereColumn('greeting_card_replies.updated_at', '>', 'greeting_cards.replies_seen_at'))])->live()
            ->where(fn ($query) => $request->user() ? $query->where('user_id', $request->user()->id) : $query->whereKey($ids)->whereNull('user_id'))
            ->latest('id')->limit($limit)->get();
    }

    /** Cards made before signing in belong to the visitor as soon as they have an account. */
    public function claim(User $user): void
    {
        $ids = request()->hasSession() ? $this->remembered(request()) : [];
        if ($ids) {
            request()->session()->forget(self::SESSION);
            Cookie::queue(Cookie::forget(self::COOKIE));
            GreetingCard::whereKey($ids)->whereNull('user_id')->update(['user_id' => $user->id]);
            if (!config('account_security.enforce_verified') || $user->hasVerifiedEmail()) {
                $this->keep($user);
            }
        }
    }

    public function keep(User $user): void
    {
        GreetingCard::where('user_id', $user->id)->update(['expires_at' => null]);
    }

    /** The year being welcomed: from October it is the next one. */
    public static function newYear(?Carbon $moment = null): string
    {
        $moment ??= now(config('cards.timezone', 'Asia/Kolkata'));

        return (string) ($moment->month >= 10 ? $moment->year + 1 : $moment->year);
    }

    /** @return array<string, array{url: ?string, drop: float, loop: float}> What the player needs to know about each song. */
    public static function tracks(): array
    {
        return collect(config('cards.music'))->map(fn ($song, $key) => [
            'url' => $key === 'none' ? null : Asset::url("audio/cards/$key.mp3"), 'drop' => $song['drop'], 'loop' => $song['loop'],
        ])->all();
    }

    /** The colours of one card: the ones that belong to its scene, or a set the sender chose. */
    public static function look(string $scene, ?string $colour = 'match'): array
    {
        $scenes = config('cards.scenes');
        $home = $scenes[$scene] ?? $scenes['midnight'];
        $look = config('cards.colours')[$colour] ?? null;
        if (!$look) {
            return $home['look'];
        }
        // On a daylight sky the name needs dark letters.
        return ['name' => empty($home['day']) ? $look['name'] : $look['day']] + \Illuminate\Support\Arr::except($look, ['title', 'day']);
    }

    /** Those colours as CSS variables for the player. */
    public static function style(array $look): string
    {
        return "--paper-c:{$look['paper']};--ink-c:{$look['ink']};--gold:{$look['accent']};--env:{$look['env']};--env-deep:{$look['deep']};--env-in:{$look['lining']};--wax:{$look['wax']};--wax-ink:{$look['stamp']}";
    }

    public static function visitor(Request $request): string
    {
        return (string) Pii::index('card-visitor', $request->user() ? 'user:' . $request->user()->id : $request->session()->getId());
    }

    public static function path(string $file): string
    {
        return storage_path('app/cards/' . basename($file));
    }

    private function fill(GreetingCard $card, Request $request, array $data): GreetingCard
    {
        $opens = empty($data['opens_at']) ? null : Carbon::parse($data['opens_at'])->utc();
        $card->fill(collect($data)->only(['to_name', 'from_name', 'headline', 'message', 'occasion', 'scene', 'music', 'lettering'])->all() + [
            'colour' => $data['colour'] ?? $card->colour ?? 'match',
            'sky' => $data['occasion'] === 'new-year' ? self::newYear($opens?->copy()->addHours(12)) : null,
            // A moment that has already passed simply means the card is open.
            'opens_at' => $opens?->isFuture() ? $opens : null,
        ]);
        if ($request->boolean('remove_photo')) {
            $card->photo_path = null;
        }
        if ($request->boolean('remove_voice')) {
            $card->fill(['voice_path' => null, 'voice_seconds' => null]);
        }
        if (($request->hasFile('photo') || $request->hasFile('voice')) && !ToolAccess::canSave()) {
            throw ValidationException::withMessages(['photo' => 'Create a free account to add a photo or your voice.']);
        }
        if ($request->hasFile('photo')) {
            $file = Str::random(32) . '.jpg';
            if (!SafeImage::store($request->file('photo')->getRealPath(), self::path($file))) {
                throw ValidationException::withMessages(['photo' => 'We could not read that photo. Try another JPEG, PNG or WebP image.']);
            }
            $card->photo_path = $file;
        }
        if ($request->hasFile('voice')) {
            $file = Str::random(32) . '.wav';
            $seconds = VoiceNote::store($request->file('voice')->getRealPath(), self::path($file), config('cards.limits.voice_seconds'));
            if ($seconds === null) {
                throw ValidationException::withMessages(['voice' => 'We could not use that recording. Please record it again.']);
            }
            $card->fill(['voice_path' => $file, 'voice_seconds' => $seconds]);
        }

        return $card;
    }

    private function ownership(Request $request): array
    {
        return ['user_id' => $request->user()?->id, 'expires_at' => ToolAccess::canSave() ? null : now()->addDays(config('cards.guest_days'))];
    }

    private function remember(Request $request, GreetingCard $card): void
    {
        if (!$request->user()) {
            $request->session()->put(self::SESSION, array_slice([$card->id, ...$this->remembered($request)], 0, 60));
            $this->refresh($request);
        }
    }

    private function spend(Request $request): void
    {
        $limits = ToolAccess::canSave()
            ? ['cards:user:' . $request->user()->id => [config('cards.member_per_day'), 86400]]
            : ['cards:visitor:' . self::visitor($request) => [config('cards.guest_per_day'), 86400],
                'cards:address:' . Pii::ip($request->ip()) => [config('cards.address_per_day'), 86400],
                'cards:site' => [config('cards.site_guest_per_hour'), 3600]];
        foreach ($limits as $key => [$most, $seconds]) {
            if (RateLimiter::tooManyAttempts($key, $most)) {
                throw ValidationException::withMessages(['limit' => ToolAccess::canSave()
                    ? 'You have reached today’s limit for new cards. Please come back tomorrow.'
                    : 'You have made a lot of cards today. Create a free account to keep going.']);
            }
        }
        foreach ($limits as $key => [, $seconds]) {
            RateLimiter::hit($key, $seconds);
        }
    }

    private function slug(): string
    {
        do {
            $slug = Str::random(10);
        } while (GreetingCard::withTrashed()->where('slug', $slug)->exists());

        return $slug;
    }
}
