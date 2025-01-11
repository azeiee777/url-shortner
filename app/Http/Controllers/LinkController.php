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

    public function shorten(Request $request)
    {
        // Validate that the URL is provided and is a valid URL
        $request->validate([
            'url' => 'required|url|active_url', // Checks both structure and reachability
        ]);
                

        // Get the URL from the request
        $url = $request->input('url');

        // Check if a custom shortened URL is provided
        if ($request->customLink == null) {
            // Generate a unique short key (6 characters long)
            $shortened = Str::random(6);

            // Check for duplicate shortened URL, regenerate if exists
            while (Link::where('shortened_url', $shortened)->exists()) {
                $shortened = Str::random(6); // Generate a new unique shortened URL
            }
        } else {
            // If a custom URL is provided, use it
            $shortened = $request->customLink;

            // Check if the custom shortened URL already exists in the database
            if (Link::where('shortened_url', $shortened)->exists()) {
                return back()->with('error', 'Shortened URL already taken. Please choose a different one.');
            }
        }

        // Store the original URL and shortened URL in the database
        $link = Link::create([
            'url' => $url,
            'shortened_url' => $shortened,
        ]);

        // Return the shortened URL to the user with success message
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
