@props(['alt'])

@php
    $english = app()->getLocale() === 'en';
    $suffix = $english ? '-en' : '';
    $width = $english ? 1792 : 1650;
    $height = $english ? 574 : 529;
@endphp

<img src="{{ asset('images/logo'.$suffix.'.webp') }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}" {{ $attributes->class('[html[data-theme=light]_&]:hidden') }}>
<img src="{{ asset('images/logo-dark'.$suffix.'.webp') }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}" {{ $attributes->class('hidden [html[data-theme=light]_&]:block') }}>
