@if(session('success') || session('status'))<x-notice tone="good">{{ session('success') ?: session('status') }}</x-notice>@endif
@if(session('error'))<x-notice tone="bad">{{ session('error') }}</x-notice>@endif
