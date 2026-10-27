@props(['background' => 'light', 'class' => ''])

@php
    // Note: taktik-logo-for-dark-bg.png is actually the BLACK logo
    // taktik-logo-for-light-bg.png is actually the WHITE logo
    $logoFile = $background === 'dark' ? 'taktik-logo-for-light-bg.png' : 'taktik-logo-for-dark-bg.png';
@endphp

<img src="{{ asset('images/branding/' . $logoFile) }}" alt="{{ config('app.name', 'TAKTIK') }}" class="{{ $class }}">
