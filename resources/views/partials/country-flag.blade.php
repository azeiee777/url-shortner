@php($flagCode = \App\Support\CountryFlags::code($country))
@if($flagCode)<img class="flag" src="{{ asset('vendor/flag-icons/flags/4x3/' . $flagCode . '.svg') }}" width="22" height="16" alt="" loading="lazy">@else<x-icon name="globe"/>@endif
