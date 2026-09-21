<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\LinkClick;
use App\Models\Visit;
use App\Services\LinkManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Jenssegers\Agent\Agent;
use Stevebauman\Location\Facades\Location;

class LinkController extends Controller
{
    public function index()
    {
        Visit::firstOrCreate(['ip_address' => request()->ip()]);

        return view('url-shortener');
    }

    public function shorten(Request $request, LinkManagementService $manager)
    {
        try {
            $link = $manager->create([
                'url' => $request->input('url'),
                'alias' => $request->input('customLink'),
            ], $request->user());
        } catch (ValidationException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => collect($exception->errors())->flatten()->first(), 'errors' => $exception->errors()], 422);
            }

            return back()->withInput($request->only('url', 'customLink'))->withErrors($exception->errors())->with('error', collect($exception->errors())->flatten()->first());
        } catch (\Throwable $exception) {
            Log::error('URL shortening failed', ['exception' => get_class($exception)]);
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => 'Unable to create this link. Please try again.'], 500);
            }

            return back()->with('error', 'Unable to create this link. Please try again.');
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'shortened' => url($link->shortened_url)]);
        }

        return back()->with('shortened', url($link->shortened_url));
    }

    public function redirect(Request $request, $shortened_url)
    {
        $link = Link::where('shortened_url', $shortened_url)->first();
        if (!$link) {
            return $this->privateResponse(response()->view('errors.link-not-found', [], 404));
        }
        if ($link->expires_at && $link->expires_at->isPast()) {
            return $this->privateResponse(response()->view('links.expired', compact('link'), 410));
        }
        if ($link->password_hash && !hash_equals($this->unlockFingerprint($link), (string) $request->session()->get('unlocked_links.' . $link->id, ''))) {
            return $this->privateResponse(response()->view('links.unlock', compact('link')));
        }

        // Tracking must never prevent an otherwise-valid destination redirect.
        try {
            $agent = new Agent();
            $ip = $request->ip();
            $position = false;
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                $position = Cache::remember('geo:' . hash_hmac('sha256', $ip, config('app.key')), 3600, function () use ($ip) {
                    return Location::get($ip) ?: false;
                });
            }
            $device = $agent->isRobot() ? 'bot' : ($agent->isTablet() ? 'tablet' : ($agent->isMobile() ? 'mobile' : 'desktop'));
            LinkClick::create([
                'link_id' => $link->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referrer' => $request->headers->get('referer'),
                'country' => $position ? $position->countryName : null,
                'city' => $position ? $position->cityName : null,
                'os' => $agent->platform() ?: null,
                'browser' => $agent->browser() ?: null,
                'device' => $device,
            ]);
            $link->increment('click_count');
        } catch (\Throwable $exception) {
            Log::error('Click tracking failed', ['link_id' => $link->id, 'exception' => get_class($exception)]);
        }

        return $this->privateResponse(redirect()->away($link->url));
    }

    public function unlock(Request $request, $shortened_url)
    {
        $link = Link::where('shortened_url', $shortened_url)->firstOrFail();
        if ($link->expires_at && $link->expires_at->isPast()) {
            return $this->privateResponse(response()->view('links.expired', compact('link'), 410));
        }
        if (!$link->password_hash) {
            return $this->privateResponse(redirect()->to(url($link->shortened_url)));
        }
        $request->validate(['password' => ['required', 'string', 'max:100']]);
        if (!Hash::check($request->input('password'), $link->password_hash)) {
            return $this->privateResponse(back()->withErrors(['password' => 'That password is not correct. Please try again.']));
        }
        // A password change invalidates previous unlocks without retaining secrets.
        $request->session()->put('unlocked_links.' . $link->id, $this->unlockFingerprint($link));

        return $this->privateResponse(redirect()->to(url($link->shortened_url)));
    }

    private function unlockFingerprint(Link $link): string
    {
        return hash_hmac('sha256', $link->id . '|' . $link->password_hash, config('app.key'));
    }

    private function privateResponse($response)
    {
        $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
