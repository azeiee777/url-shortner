<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use App\Models\Visit;
use Illuminate\Support\Str;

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

    // Handle the shortening of the URL
    public function shorten(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);
        $url = $request->input('url');

        if ($request->customLink == null) {
            // Generate a unique short key (6 characters long)
            $shortened = Str::random(6);
        } else {
            $shortened = $request->customLink;
        }

        // Store the original URL and shortened URL in the database
        $link = Link::create([
            'url' => $url,
            'shortened_url' => $shortened,
        ]);

        // Return the shortened URL to the user
        return back()->with('shortened', url($shortened));
    }

    // Redirect to the original URL based on the short key
    public function redirect($shortened_url)
    {
        $link = Link::where('shortened_url', $shortened_url)->first();

        if (!$link) {
            return redirect('/')->with('error', 'This link does not exist.');
        }

        return redirect($link->url);
    }
}
