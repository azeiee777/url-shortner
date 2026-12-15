<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Advertising;
use App\Support\Settings;
use Illuminate\Http\Request;

class AdsController extends Controller
{
    public function index()
    {
        return view('admin.ads', ['ads' => Advertising::settings(), 'clientReady' => Advertising::validClient(), 'client' => config('ads.client')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'slots.inline' => ['nullable', 'regex:/\A\d{6,20}\z/'],
            'slots.bottom' => ['nullable', 'regex:/\A\d{6,20}\z/'],
        ], ['slots.*.regex' => 'An ad unit ID contains only numbers. Copy it from your AdSense ad unit.']);

        $pages = [];
        foreach (array_keys(Advertising::GROUPS) as $group) {
            $pages[$group] = $request->boolean("pages.$group");
        }
        Settings::put('ads', [
            'enabled' => $request->boolean('enabled'), 'auto' => $request->boolean('auto'), 'house' => $request->boolean('house'),
            'pages' => $pages,
            'slots' => ['inline' => (string) ($data['slots']['inline'] ?? ''), 'bottom' => (string) ($data['slots']['bottom'] ?? '')],
        ]);

        return back()->with('success', $request->boolean('enabled') ? 'Saved. Google ads are on for the pages you chose.' : 'Saved. Google ads are off everywhere.');
    }
}
