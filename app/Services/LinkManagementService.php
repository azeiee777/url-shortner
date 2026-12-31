<?php

namespace App\Services;

use App\Helpers\SafeUrl;
use App\Models\Link;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LinkManagementService
{
    public const UTM_FIELDS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

    public const MAX_URL = 2048;

    // These paths belong to the application, so an alias here could never resolve.
    public const RESERVED_ALIASES = ['about', 'account', 'admin', 'ads', 'api', 'billing', 'cards', 'celebration', 'contact', 'dashboard', 'email', 'forgot-password', 'guides', 'help', 'legal', 'login', 'logout', 'preview', 'pricing', 'privacy-policy', 'public', 'register', 'report', 'reset-password', 'robots', 'server', 'session', 'shorten', 'sitemap', 'start', 'terms', 'terms-of-service', 'refund-policy', 'tools', 'storage', 'up'];

    /** @param array $system Values decided by the application, never by the request. */
    public function create(array $input, ?User $user = null, bool $advanced = false, array $system = []): Link
    {
        $rules = [
            'url' => ['required', 'string', 'url', 'max:' . self::MAX_URL],
            'alias' => ['nullable', 'string', 'min:3', 'max:80', 'regex:/\A[a-zA-Z0-9_-]+\z/', Rule::unique('links', 'shortened_url')],
        ];
        $data = Validator::make($input, $rules)->validate();
        if (!empty($data['alias']) && in_array(strtolower($data['alias']), self::RESERVED_ALIASES, true)) {
            throw ValidationException::withMessages(['alias' => 'This alias is reserved. Please choose another.']);
        }

        $attributes = $advanced ? $this->controls($input, $user) : ['url' => $data['url']];
        $this->validateDestination($attributes['url']);
        $attributes['user_id'] = $user ? $user->id : null;
        $attributes = $system + $attributes;

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $attributes['shortened_url'] = !empty($data['alias']) ? $data['alias'] : Str::random(8);
            try {
                $link = \Illuminate\Support\Facades\DB::transaction(function () use ($attributes) {
                    $link = Link::create($attributes);
                    app(SecurityAudit::class)->record(request(), 'link.created', $link->id);
                    return $link;
                });
                app(SecurityAlerts::class)->inspect($link);

                return $link;
            } catch (QueryException $exception) {
                // Concurrent requests can pass the uniqueness validation together.
                if (!in_array((string) $exception->getCode(), ['23000', '23505'], true)
                    || !Link::withTrashed()->where('shortened_url', $attributes['shortened_url'])->exists()) {
                    throw $exception;
                }
                if (!empty($data['alias'])) {
                    throw ValidationException::withMessages(['alias' => 'This alias was just taken. Please choose another.']);
                }
            }
        }

        throw ValidationException::withMessages(['alias' => 'We could not reserve a short link. Please try again.']);
    }

    public function update(Link $link, array $input, User $user): Link
    {
        abort_unless((int) $link->user_id === (int) $user->id, 404);
        abort_if($link->blocked_at !== null, 403, 'This link was disabled for safety. Contact support if you think this is a mistake.');
        if (!$user->hasFeature('link_controls')) {
            // A downgrade must never trap an owner behind old access restrictions.
            $data = Validator::make($input, [
                'remove_password' => ['sometimes', 'boolean'],
                'remove_expiry' => ['sometimes', 'boolean'],
            ])->validate();
            abort_unless(!empty($data['remove_password']) || !empty($data['remove_expiry']), 403, 'Upgrade to change link settings. Removing existing protection remains free.');
            if (!empty($data['remove_password'])) {
                $link->password_hash = null;
            }
            if (!empty($data['remove_expiry'])) {
                $link->expires_at = null;
            }
            $link->save();

            return $link;
        }
        $attributes = $this->controls($input, $user, $link);
        $this->validateDestination($attributes['url']);
        $link->fill($attributes)->save();
        if ($link->wasChanged('url')) {
            app(SecurityAlerts::class)->inspect($link);
        }

        return $link;
    }

    private function controls(array $input, User $user, ?Link $link = null): array
    {
        abort_unless($user->hasFeature('link_controls'), 403, 'Link controls are included with Pro.');
        $rules = [
            'url' => ['required', 'string', 'url', 'max:' . self::MAX_URL],
            'expires_at' => ['nullable', 'date'],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
            'remove_password' => ['sometimes', 'boolean'],
            'campaign' => ['nullable', 'string', 'max:80'],
            'direct' => ['sometimes', 'boolean'],
        ];
        foreach (self::UTM_FIELDS as $field) {
            $rules[$field] = ['nullable', 'string', 'max:100'];
        }
        $data = Validator::make($input, $rules)->validate();
        $attributes = ['url' => $data['url']];

        if (array_key_exists('expires_at', $data)) {
            $expiry = !empty($data['expires_at']) ? \Carbon\Carbon::parse($data['expires_at']) : null;
            // An already-expired link may still have its other settings edited.
            if ($expiry && $expiry->isPast() && (!$link || !$link->expires_at || $expiry->format('Y-m-d H:i') !== $link->expires_at->format('Y-m-d H:i'))) {
                throw ValidationException::withMessages(['expires_at' => 'Choose an expiry in the future, or clear it to reactivate this link.']);
            }
            $attributes['expires_at'] = $expiry;
        }
        if (!empty($data['password'])) {
            $attributes['password_hash'] = Hash::make($data['password']);
        } elseif (!empty($data['remove_password'])) {
            $attributes['password_hash'] = null;
        }

        if (array_key_exists('direct', $data)) {
            // Still subject to every safety check at redirect time; omitted keeps the current value.
            $attributes['direct'] = (bool) $data['direct'];
        }

        if (array_key_exists('campaign', $data)) {
            abort_unless($user->hasFeature('campaigns'), 403, 'Campaign organization is included with Pro.');
            $attributes['campaign'] = isset($data['campaign']) ? trim($data['campaign']) : null;
            $attributes['campaign'] = $attributes['campaign'] ?: null;
        }
        if (array_intersect(array_keys($data), self::UTM_FIELDS)) {
            abort_unless($user->hasFeature('utm_builder'), 403, 'Campaign URL building is included with Pro.');
            $attributes['url'] = $this->withUtm($data['url'], $data);
        }

        Validator::make($attributes, ['url' => ['required', 'string', 'url', 'max:' . self::MAX_URL]])->validate();

        return $attributes;
    }

    public function withUtm(string $url, array $values): string
    {
        // Preserve fragments, duplicate unrelated parameters and signed query strings.
        $fragment = '';
        if (($position = strpos($url, '#')) !== false) {
            $fragment = substr($url, $position);
            $url = substr($url, 0, $position);
        }
        $parts = explode('?', $url, 2);
        $parameters = isset($parts[1]) && $parts[1] !== '' ? explode('&', $parts[1]) : [];
        foreach (self::UTM_FIELDS as $field) {
            if (!array_key_exists($field, $values)) {
                continue;
            }
            $parameters = array_values(array_filter($parameters, function ($parameter) use ($field) {
                return urldecode(explode('=', $parameter, 2)[0]) !== $field;
            }));
            if (isset($values[$field]) && trim($values[$field]) !== '') {
                $parameters[] = $field . '=' . rawurlencode(trim($values[$field]));
            }
        }

        return $parts[0] . ($parameters ? '?' . implode('&', $parameters) : '') . $fragment;
    }

    private function validateDestination(string $url): void
    {
        $host = rtrim(strtolower((string) parse_url($url, PHP_URL_HOST)), '.');
        $appHost = rtrim(strtolower((string) parse_url(config('app.url'), PHP_URL_HOST)), '.');
        if ($host === $appHost || in_array($host, ['tinyurls.in', 'www.tinyurls.in'], true)) {
            throw ValidationException::withMessages(['url' => 'Use the original destination URL, rather than another TinyUrls link.']);
        }
        $safety = SafeUrl::check($url);
        if (!$safety['safe']) {
            throw ValidationException::withMessages(['url' => $safety['reason']]);
        }
    }
}
