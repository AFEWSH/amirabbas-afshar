@props(['links'])

@php
    $channels = $links->filter(function ($link) {
        $host = strtolower(parse_url($link->url, PHP_URL_HOST) ?: '');

        return in_array($link->icon_key, ['telegram', 'whatsapp', 'instagram'], true)
            || in_array($host, ['t.me', 'telegram.me', 'wa.me', 'whatsapp.com', 'api.whatsapp.com', 'instagram.com', 'www.instagram.com'], true);
    })->take(4);
@endphp

<div class="home-quick-contact">
    <button type="button" id="home-quick-contact-trigger" class="home-quick-trigger" popovertarget="home-quick-contact"
        aria-label="{{ __('Contact options') }}">
        <svg class="home-quick-chat size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20.5 11.5a8.5 8.5 0 0 1-8.5 8.5H4l1.6-3.8A8.5 8.5 0 1 1 20.5 11.5Z M8.5 10.5h7m-7 3h4"/>
        </svg>
        <svg class="home-quick-close size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
            stroke-linecap="round" aria-hidden="true">
            <path d="m6.5 6.5 11 11m0-11-11 11"/>
        </svg>
    </button>

    <div id="home-quick-contact" class="home-quick-options" popover role="group" aria-label="{{ __('Contact options') }}">
        @foreach($channels as $channel)
            <a class="home-quick-option" href="{{ $channel->url }}" target="_blank" rel="noopener noreferrer">
                <span dir="auto">{{ $channel->publicText('label') }}</span>
                <x-contact-icon :url="$channel->url" :icon="$channel->icon_key" />
            </a>
        @endforeach
        <a class="home-quick-option" href="#contact">
            <span dir="auto">{{ __('Contact') }}</span>
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21s6.5-4.1 6.5-11a6.5 6.5 0 1 0-13 0C5.5 16.9 12 21 12 21Z"/>
                <circle cx="12" cy="10" r="2"/>
            </svg>
        </a>
        <button type="button" class="home-quick-option" data-contact-open aria-haspopup="dialog" aria-controls="contact-dialog">
            <span dir="auto">{{ __('Send message') }}</span>
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 6h16v12H4Z m0 1 8 6 8-6"/>
            </svg>
        </button>
    </div>
</div>
