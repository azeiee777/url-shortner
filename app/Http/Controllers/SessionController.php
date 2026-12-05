<?php
namespace App\Http\Controllers;

use App\Support\SessionPolicy;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function status(Request $request)
    {
        return response()->json([
            'server_time' => now()->timestamp,
            'expires_at' => (int)$request->session()->get('idle_last_activity') + SessionPolicy::minutes($request->user()) * 60,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function expire(Request $request)
    {
        // Middleware enforces expiry using the server clock, never client input.
        return $this->status($request)->setStatusCode(409);
    }
}
