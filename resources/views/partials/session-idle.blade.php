@auth
<link rel="stylesheet" href="{{ asset('css/session-idle.css') }}?v=20261013-1">
<aside id="session-idle-warning" class="session-idle-warning" role="alert" hidden
    data-status="{{ route('session.status') }}" data-activity="{{ route('session.activity') }}" data-expire="{{ route('session.expire') }}"
    data-login="{{ route('login', ['session_expired' => 1]) }}" data-channel="{{ session('idle_channel') }}"
    data-server-time="{{ now()->timestamp }}" data-expires="{{ (int) session('idle_last_activity', now()->timestamp) + \App\Support\SessionPolicy::minutes(auth()->user()) * 60 }}">
    <div><strong>Your session is about to expire</strong><p>Sign-out in <span data-idle-countdown>2:00</span> due to inactivity.</p><p data-idle-error hidden>Connection interrupted. Retry to keep your session active.</p></div>
    <button type="button" data-idle-stay>Stay signed in</button>
</aside>
<script src="{{ asset('js/session-idle.js') }}?v=20261013-1" defer></script>
@endauth
