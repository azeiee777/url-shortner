<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FoundingOffers;
use App\Support\LaunchOffer;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OffersController extends Controller
{
    public function index(FoundingOffers $offers)
    {
        return view('admin.offers', [
            'lifetime' => $offers->status('lifetime'), 'monthly' => $offers->status('monthly'),
            'enabled' => (bool) Settings::get('offer.enabled', true), 'live' => LaunchOffer::current(),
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

        return back()->with('success', 'Offer saved. The homepage, pricing page and checkout all use these numbers now.');
    }
}
