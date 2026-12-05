<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function complete(Request $request)
    {
        $user = $request->user();
        if (!$user->onboarding_completed_at) {
            $user->onboarding_completed_at = now();
            $user->save();
        }
        return response()->json(['saved' => true]);
    }
}
