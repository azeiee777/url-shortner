{{-- Label, input, hint and error, wired together for screen readers. --}}
@props(['name', 'label', 'type' => 'text', 'hint' => null, 'value' => null, 'id' => null, 'bag' => 'default'])
@php
    $id ??= str_replace(['[', ']', '.'], '-', $name);
    $error = $errors->getBag($bag)->first($name);
    $described = trim(($hint ? "$id-hint " : '') . ($error ? "$id-error" : ''));
    $current = $type === 'password' ? null : old($name, $value);
@endphp
<div class="field">
    <label for="{{ $id }}">{{ $label }}</label>
    @if($type === 'password')
        <div class="input-group"><input {{ $attributes->merge(['class' => 'input']) }} id="{{ $id }}" name="{{ $name }}" type="password" @if($error) aria-invalid="true" @endif @if($described) aria-describedby="{{ $described }}" @endif><button type="button" class="icon-btn" data-reveal="{{ $id }}" aria-label="Show password" aria-pressed="false"><x-icon name="eye"/></button></div>
    @elseif($type === 'textarea')
        <textarea {{ $attributes->merge(['class' => 'input']) }} id="{{ $id }}" name="{{ $name }}" @if($error) aria-invalid="true" @endif @if($described) aria-describedby="{{ $described }}" @endif>{{ $current }}</textarea>
    @else
        <input {{ $attributes->merge(['class' => 'input']) }} id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $current }}" @if($error) aria-invalid="true" @endif @if($described) aria-describedby="{{ $described }}" @endif>
    @endif
    @if($hint)<p class="hint" id="{{ $id }}-hint">{{ $hint }}</p>@endif
    @if($error)<p class="error" id="{{ $id }}-error"><x-icon name="circle-alert"/> {{ $error }}</p>@endif
</div>
