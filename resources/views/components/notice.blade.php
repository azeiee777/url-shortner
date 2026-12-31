@props(['tone' => 'info', 'icon' => null])
<div {{ $attributes->class(['notice', $tone => $tone !== 'info'])->merge(['role' => in_array($tone, ['bad', 'warn'], true) ? 'alert' : 'status']) }}>
    <x-icon :name="$icon ?? ['good' => 'circle-check', 'bad' => 'circle-alert', 'warn' => 'triangle-alert'][$tone] ?? 'info'"/>
    <div>{{ $slot }}</div>
</div>
