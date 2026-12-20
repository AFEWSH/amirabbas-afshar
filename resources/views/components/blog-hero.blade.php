@props(['backUrl', 'backLabel', 'title'])

<header class="blog-hero">
    <div class="blog-hero-copy" data-home-reveal>
        <a class="blog-back" href="{{ $backUrl }}">
            <span aria-hidden="true">{{ app()->getLocale() === 'fa' ? '→' : '←' }}</span>
            {{ $backLabel }}
        </a>
        <h1 class="home-heading-shimmer">{{ $title }}</h1>
        {{ $slot }}
    </div>

    <div class="blog-hero-art" aria-hidden="true">
        <div class="blog-hero-icon home-hero-portrait">
            <x-blog-icon />
        </div>
    </div>
</header>
