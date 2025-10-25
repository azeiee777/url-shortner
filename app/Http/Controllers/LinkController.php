<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use App\Models\Visit;
use Illuminate\Support\Str;
use App\Helpers\SafeUrl;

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
        try {
            $request->validate([
                'url' => 'required|url|active_url',
            ]);

            $url = $request->input('url');
            $safety = SafeUrl::check($url);

            if (!$safety['safe']) {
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
                    return back()->with('error', 'Shortened URL already taken. Please choose a different one.');
                }
            }

            $link = Link::create([
                'url' => $url,
                'shortened_url' => $shortened,
            ]);

            return back()->with('shortened', url($shortened));
        } catch (\Exception $e) {
            \Log::error('Error in URL shortening', ['error' => $e->getMessage()]);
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

            return redirect($link->url);
        } catch (\Exception $e) {
            \Log::error('Error in redirect', ['error' => $e->getMessage()]);
            return redirect('/')->with('error', 'Unable to redirect at the moment.');
        }
    }
}
