@php($flagCode = \App\Support\CountryFlags::code($country))
@if($flagCode)
    <img class="aa-flag" src="{{ asset('vendor/flag-icons/flags/4x3/' . $flagCode . '.svg') }}" width="28" height="21" alt="" loading="lazy">
@else
    <span class="aa-flag aa-flag-unknown" aria-hidden="true"><i class="fas fa-globe"></i></span>
@endif
