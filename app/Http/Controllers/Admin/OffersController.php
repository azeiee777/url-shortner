<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeEmail;
use App\Models\User;
use App\Services\FoundingOffers;
use App\Support\LaunchOffer;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class OffersController extends Controller
{
    public function index(FoundingOffers $offers)
    {
        return view('admin.offers', [
            'lifetime' => $offers->status('lifetime'), 'monthly' => $offers->status('monthly'),
            'enabled' => (bool) Settings::get('offer.enabled', true), 'live' => LaunchOffer::current(),
            'welcome' => (bool) Settings::get('welcome.enabled', true),
            'welcomed' => User::where('welcomed_at', '>=', now()->subDays(7))->count(),
        ]);
    }

    public function update(Request $request, FoundingOffers $offers)
    {
        $data = $request->validate([
            'lifetime_places' => ['required', 'integer', 'min:0', 'max:100000'],
            'monthly_places' => ['required', 'integer', 'min:0', 'max:100000'],
            'ends_at' => ['nullable', 'date', 'after:now'],
        ], ['ends_at.after' => 'Choose a time in the future, or leave it empty.']);

        foreach (['lifetime', 'monthly'] as $interval) {
            if ($data[$interval . '_places'] < ($offers->status($interval)['purchased'] ?? 0)) {
                throw ValidationException::withMessages([$interval . '_places' => 'More places than this have already been sold.']);
            }
            DB::table('founding_offers')->where('billing_interval', $interval)->update(['capacity' => $data[$interval . '_places'],
                'ends_at' => $interval === 'lifetime' && !empty($data['ends_at']) ? \Illuminate\Support\Carbon::parse($data['ends_at']) : null, 'updated_at' => now()]);
        }
        Settings::put('offer', ['enabled' => $request->boolean('enabled')]);

        return back()->with('success', 'Offer saved. The homepage, pricing page, welcome email and checkout all use these numbers now.');
    }

    public function welcome(Request $request)
    {
        Settings::put('welcome', ['enabled' => $request->boolean('enabled')]);

        return back()->with('success', $request->boolean('enabled') ? 'New members will get the welcome email.' : 'The welcome email is off.');
    }

    public function previewWelcome(Request $request)
    {
        return response(WelcomeEmail::sample($request->user())->render());
    }

    /** Sends the real thing, so it can be judged in a real inbox. It does not count as the admin's own welcome. */
    public function testWelcome(Request $request)
    {
        try {
            Mail::to($request->user()->email)->send(WelcomeEmail::sample($request->user()));
        } catch (\Throwable $exception) {
            Log::error('Welcome email test failed', ['exception' => $exception::class]);

            return back()->with('error', 'The email could not be sent. Check the Email sender page, then try again.');
        }

        return back()->with('success', 'Sent to your own address. Look in Promotions and Spam too.');
    }
}
