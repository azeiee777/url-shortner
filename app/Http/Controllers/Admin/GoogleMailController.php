<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GmailConnection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;

class GoogleMailController extends Controller
{
    private function owner(Request $request): void
    {
        abort_unless(config('gmail.enabled') && $request->user()?->is_admin
            && (int) $request->user()->id === (int) config('gmail.owner_id') && config('gmail.owner_id') > 0, 403);
    }

    public function index(Request $request, GmailConnection $gmail)
    {
        $this->owner($request);
        return response()->view('admin.google-mail', ['configured' => $gmail->configured(), 'connected' => $gmail->connected()])
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function start(Request $request, GmailConnection $gmail)
    {
        $this->owner($request);
        $request->validate(['current_password' => 'required|string']);
        if (!Hash::check($request->input('current_password'), $request->user()->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }
        $state = bin2hex(random_bytes(32));
        $verifier = rtrim(strtr(base64_encode(random_bytes(64)), '+/', '-_'), '=');
        $request->session()->put('gmail.oauth', ['state' => $state, 'verifier' => $verifier, 'started' => time(), 'owner' => $request->user()->id]);
        try {
            $url = $gmail->authorizationUrl($state, rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='));
            return redirect()->away($url)->header('Referrer-Policy', 'no-referrer');
        } catch (Throwable) {
            $request->session()->forget('gmail.oauth');
            return redirect()->route('admin.mail.google')->with('error', 'Google mail configuration needs attention. No account access was changed.');
        }
    }

    public function callback(Request $request, GmailConnection $gmail)
    {
        $this->owner($request);
        $oauth = $request->session()->pull('gmail.oauth');
        abort_unless(is_array($oauth) && isset($oauth['state'], $oauth['verifier'], $oauth['started'], $oauth['owner'])
            && (int) $oauth['owner'] === (int) $request->user()->id && time() - $oauth['started'] < 600
            && is_string($request->query('state')) && hash_equals($oauth['state'], $request->query('state')), 403);
        if ($request->query('error') || !is_string($request->query('code')) || strlen($request->query('code')) > 4096) {
            return redirect()->route('admin.mail.google')->with('error', 'Google authorization was cancelled. The existing connection is unchanged.');
        }
        try {
            $gmail->connect($request->query('code'), $oauth['verifier']);
            return redirect()->route('admin.mail.google')->with('success', 'Google mail connected. Send a delivery test before enabling verification.');
        } catch (Throwable) {
            return redirect()->route('admin.mail.google')->with('error', 'Connection failed. Authorize only the Zehn sender account and grant send access, then retry.');
        }
    }

    public function test(Request $request, GmailConnection $gmail)
    {
        $this->owner($request);
        if (!$gmail->connected()) { return back()->with('error', 'Connect the sender first.'); }
        try {
            Mail::mailer('gmail')->raw('TinyUrls verification-mail delivery test. Google accepted submission, but please confirm this message reached the inbox before activating email verification.', function ($message) {
                $message->from(config('gmail.sender'), 'TinyUrls · Zehn Technology')->to(config('gmail.sender'))
                    ->subject('TinyUrls Google mail delivery test — '.now()->toIso8601String());
            });
            return back()->with('success', 'Google accepted the test. Check the Zehn inbox and spam folder; this is not yet proof of inbox delivery.');
        } catch (Throwable) {
            return back()->with('error', 'Google could not accept the test. Check the connection before enabling verification.');
        }
    }
}
