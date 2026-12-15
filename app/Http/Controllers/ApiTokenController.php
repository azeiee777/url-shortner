<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApiTokenController extends Controller
{
    public function index(Request $request)
    {
        $tokens = $request->user()->tokens()->where('name', 'like', 'links:%')->latest()->get();
        $used = (int) DB::table('api_link_usage')->where('user_id', $request->user()->id)->where('month', now()->format('Y-m'))->value('created_count');

        return response()->view('dashboard.api', compact('tokens', 'used'))->header('Cache-Control', 'private, no-store');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasFeature('api_access'), 403, 'API access is included with Pro.');
        $request->validate(['name' => ['required', 'string', 'max:60'], 'access' => ['required', 'in:read,write'], 'expires' => ['nullable', 'in:90,365,never']]);
        $token = DB::transaction(function () use ($request) {
            $request->user()->newQuery()->whereKey($request->user()->id)->lockForUpdate()->first();
            if ($request->user()->tokens()->where('name', 'like', 'links:%')->count() >= 5) {
                throw ValidationException::withMessages(['name' => 'Revoke an existing key before creating another. You can have 5 active keys.']);
            }
            $abilities = $request->input('access') === 'write' ? ['links:read', 'links:write'] : ['links:read'];

            return $request->user()->createToken('links:' . $request->input('name'), $abilities,
                ctype_digit((string) $request->input('expires')) ? now()->addDays((int) $request->input('expires')) : null);
        });

        return redirect()->route('dashboard.api')->with('api_token', $token->plainTextToken)->with('success', 'API key created. Copy it now; it is only shown once.');
    }

    public function destroy(Request $request, $id)
    {
        $request->user()->tokens()->where('name', 'like', 'links:%')->findOrFail($id)->delete();

        return redirect()->route('dashboard.api')->with('success', 'API key revoked. It can no longer access your links.');
    }
}
