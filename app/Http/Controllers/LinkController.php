<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\LinkClick;
use App\Models\Visit;
use App\Services\LinkManagementService;
use App\Services\FoundingOffers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Jenssegers\Agent\Agent;
use Stevebauman\Location\Facades\Location;

class LinkController extends Controller
{
    public function index(FoundingOffers $foundingOffers)
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        Visit::firstOrCreate(['ip_address' => request()->ip()]);

        return view('url-shortener', ['offerStatus' => [
            'monthly' => $foundingOffers->status('monthly'),
            'lifetime' => $foundingOffers->status('lifetime'),
        ]]);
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
        return $this->preview($request, $shortened_url);
    }

    public function preview(Request $request, string $shortened_url)
    {
        $link = Link::where('shortened_url', $shortened_url)->first();
        if (!$link) {
            return $this->privateResponse(response()->view('errors.link-not-found', [], 404));
        }
        try {
            app(\App\Services\LinkSafety::class)->recordClick($request, $link);
        } catch (\Throwable $exception) {
            Log::error('Click recording failed', ['link_id' => $link->id, 'exception' => $exception::class]);
            return $this->privateResponse(response('Unable to record this visit safely. Please try again shortly.', 503));
        }
        if ($link->expires_at && $link->expires_at->isPast()) {
            return $this->privateResponse(response()->view('links.expired', compact('link'), 410));
        }
        $mandatory = \App\Services\LinkSafety::mandatoryPolicy($link->url);
        if (!$mandatory['safe']) {
            return $this->privateResponse(response()->view('links.preview', [
                'link'=>$link,'destinationHost'=>$link->password_hash ? 'Protected destination' : (parse_url($link->url,PHP_URL_HOST) ?: 'Unknown destination'),
                'displayedDestination'=>$link->password_hash ? 'Destination hidden because this link is password-protected.' : $link->url,
                'blocked'=>true,'warning'=>true,'continueToken'=>null,'safetyReason'=>$mandatory['reason'],
            ],403));
        }
        if ($link->password_hash && !hash_equals($this->unlockFingerprint($link), (string) $request->session()->get('unlocked_links.' . $link->id, ''))) {
            return $this->privateResponse(response()->view('links.unlock', compact('link')));
        }

        $safety = app(\App\Services\LinkSafety::class)->assess($link->url);
        $blocked = !$safety['safe'];
        $warning = $blocked || strtolower(parse_url($link->url, PHP_URL_SCHEME) ?? '') !== 'https';
        if ($this->redirectsDirectly($link, $blocked, $warning)) {
            try {
                app(\App\Services\SecurityAudit::class)->record($request, 'link.continued', $link->id);

                return $this->privateResponse(redirect()->away($link->url));
            } catch (\Throwable $exception) {
                // Without an outbound record, fall back to the normal preview.
                Log::error('Outbound recording failed', ['link_id' => $link->id, 'exception' => $exception::class]);
            }
        }
        $continueToken = null;
        if (!$blocked) {
            $continueToken = \Illuminate\Support\Str::random(40);
            $request->session()->put('link_preview.'.$link->id, [
                'proof' => $this->previewFingerprint($link, $continueToken),
                'expires' => now()->addMinutes(10)->timestamp,
            ]);
        }
        return $this->privateResponse(response()->view('links.preview', [
            'link' => $link,
            'destinationHost' => parse_url($link->url, PHP_URL_HOST) ?: 'Unknown destination',
            'displayedDestination' => $link->url,
            'blocked' => $blocked, 'warning' => $warning, 'continueToken' => $continueToken,
            'safetyReason' => $blocked ? $safety['reason'] : ($warning ? 'This destination uses unencrypted HTTP. Proceed only if you trust its source.' : null),
        ], $blocked ? 403 : 200));
    }

    public function continueToDestination(Request $request, string $shortened_url)
    {
        $link = Link::where('shortened_url', $shortened_url)->firstOrFail();
        $data = $request->validate(['preview_token' => ['required','string','size:40']]);
        $proof = $request->session()->pull('link_preview.'.$link->id);
        if (!$proof || ($proof['expires'] ?? 0) <= now()->timestamp
            || !hash_equals((string)($proof['proof'] ?? ''), $this->previewFingerprint($link,$data['preview_token']))) {
            return $this->privateResponse(redirect()->route('link.preview',$shortened_url)->with('error','Please review the current destination before continuing.'));
        }
        if (($link->expires_at && $link->expires_at->isPast())
            || ($link->password_hash && !hash_equals($this->unlockFingerprint($link),(string)$request->session()->get('unlocked_links.'.$link->id,'')))
            || !app(\App\Services\LinkSafety::class)->assess($link->url)['safe']) {
            return $this->privateResponse(redirect()->route('link.preview',$shortened_url));
        }
        try {
            app(\App\Services\SecurityAudit::class)->record($request,'link.continued',$link->id);
        } catch (\Throwable $exception) {
            Log::error('Outbound recording failed',['link_id'=>$link->id,'exception'=>$exception::class]);
            return $this->privateResponse(response('Unable to record this action safely. Please try again shortly.',503));
        }
        return $this->privateResponse(redirect()->away($link->url));
    }

    /**
     * Opt-in direct redirects skip only the Continue step: expired, blocked, password-protected
     * and non-HTTPS links are handled above or still previewed. The owner must still have Pro.
     */
    private function redirectsDirectly(Link $link, bool $blocked, bool $warning): bool
    {
        return $link->direct && !$blocked && !$warning && !$link->password_hash
            && strtolower((string) parse_url($link->url, PHP_URL_SCHEME)) === 'https'
            && $link->user && !$link->user->trashed() && !$link->user->isBanned()
            && $link->user->hasFeature('link_controls');
    }

    private function previewFingerprint(Link $link, string $token): string
    {
        return hash_hmac('sha256',$link->id.'|'.$link->url.'|'.$link->password_hash.'|'.($link->expires_at?->timestamp ?? '').'|'.$token,config('app.key'));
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
