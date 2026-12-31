@auth
<aside id="session-idle-warning" class="session-idle-warning" role="alert" hidden
    data-status="{{ route('session.status') }}" data-activity="{{ route('session.activity') }}" data-expire="{{ route('session.expire') }}"
    data-login="{{ route('login', ['session_expired' => 1]) }}" data-channel="{{ session('idle_channel') }}"
    data-server-time="{{ now()->timestamp }}" data-expires="{{ (int) session('idle_last_activity', now()->timestamp) + \App\Support\SessionPolicy::minutes(auth()->user()) * 60 }}">
    <div class="grow"><strong>Still there?</strong><p>You will be signed out in <span data-idle-countdown>2:00</span>.</p><p data-idle-error hidden>Connection interrupted. Retry to stay signed in.</p></div>
    <button type="button" data-idle-stay>Stay signed in</button>
</aside>
<script nonce="{{ app(\App\Support\Csp::class)->nonce() }}" src="{{ \App\Support\Asset::url('js/session-idle.js') }}" defer></script>
@endauth
