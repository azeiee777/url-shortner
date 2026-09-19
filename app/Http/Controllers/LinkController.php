<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use App\Models\Visit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Helpers\SafeUrl;
use App\Models\LinkClick;
use Jenssegers\Agent\Agent;
use Stevebauman\Location\Facades\Location;

class LinkController extends Controller
{
    // Display the form for submitting a URL
    public function index()
    {
        $ipAddress = request()->ip();
        $existingVisit = Visit::where('ip_address', $ipAddress)->first();

        // If the IP doesn't exist, count this as a new visit
        if (!$existingVisit) {
            // Store the IP address in the 'visits' table
            Visit::create(['ip_address' => $ipAddress]);
        }
        return view('url-shortener');
    }

    public function shorten(Request $request)
    {
        $isApi = $request->expectsJson();

        try {
            $request->validate([
                'url' => 'required|url|active_url',
            ]);

            $url    = $request->input('url');
            $safety = SafeUrl::check($url);

            if (!$safety['safe']) {
                if ($isApi) {
                    return response()->json(['success' => false, 'error' => $safety['reason']], 422);
                }
                return back()->with('error', ['url' => $safety['reason']]);
            }

            if ($request->customLink == null) {
                $shortened = Str::random(6);
                while (Link::where('shortened_url', $shortened)->exists()) {
                    $shortened = Str::random(6);
                }
            } else {
                $shortened = $request->customLink;
                if (Link::where('shortened_url', $shortened)->exists()) {
                    if ($isApi) {
                        return response()->json(['success' => false, 'error' => 'Alias already taken.'], 422);
                    }
                    return back()->with('error', 'Shortened URL already taken. Please choose a different one.');
                }
            }

            Link::create([
                'url'           => $url,
                'shortened_url' => $shortened,
                'user_id'       => Auth::id(),
            ]);

            if ($isApi) {
                return response()->json(['success' => true, 'shortened' => url($shortened)]);
            }
            return back()->with('shortened', url($shortened));

        } catch (\Exception $e) {
            \Log::error('Error in URL shortening', ['error' => $e->getMessage()]);
            if ($isApi) {
                return response()->json(['success' => false, 'error' => 'Something went wrong. Please try again.'], 500);
            }
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function redirect($shortened_url)
    {
        try {
            $link = Link::where('shortened_url', $shortened_url)->first();

            if (!$link) {
                return redirect('/')->with('error', 'This link does not exist.');
            }

            // --- Tracking Logic ---
            try {
                $agent = new Agent();
                $ip = request()->ip();
                
                // IP Geolocation (will return false on localhost, which is fine)
                $position = Location::get($ip);
                
                // Determine device type
                $deviceType = 'desktop';
                if ($agent->isTablet()) {
                    $deviceType = 'tablet';
                } elseif ($agent->isMobile()) {
                    $deviceType = 'mobile';
                } elseif ($agent->isRobot()) {
                    $deviceType = 'bot';
                }

                LinkClick::create([
                    'link_id'    => $link->id,
                    'ip_address' => $ip,
                    'user_agent' => request()->userAgent(),
                    'referrer'   => request()->headers->get('referer'),
                    'country'    => $position ? $position->countryName : null,
                    'city'       => $position ? $position->cityName : null,
                    'os'         => $agent->platform() ?: null,
                    'browser'    => $agent->browser() ?: null,
                    'device'     => $deviceType,
                ]);

                // Increment total click count directly
                $link->increment('click_count');

            } catch (\Exception $trackingException) {
                \Log::error('Error tracking click', ['error' => $trackingException->getMessage()]);
                // We swallow tracking errors so the user is still redirected successfully
            }

            return redirect($link->url);
        } catch (\Exception $e) {
            \Log::error('Error in redirect', ['error' => $e->getMessage()]);
            return redirect('/')->with('error', 'Unable to redirect at the moment.');
        }
    }
}
