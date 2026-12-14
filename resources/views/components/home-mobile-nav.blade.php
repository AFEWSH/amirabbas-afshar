@props(['navigation'])

@php
    $items = [
        ['Services', '#services', 'M12 3 3 7.5 12 12l9-4.5L12 3Z M3 12l9 4.5 9-4.5 M3 16.5l9 4.5 9-4.5'],
        ['Projects', '#projects', 'M4 7a2 2 0 0 1 2-2h4l2 2h6a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z M10 10.5 8 13l2 2.5m4-5 2 2.5-2 2.5'],
        ['Home', '#home', 'm3 10 8-6.5a1.6 1.6 0 0 1 2 0l8 6.5 M5 9v9a2 2 0 0 0 2 2h3v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5h3a2 2 0 0 0 2-2V9'],
        ['Contact', '#contact', 'M20.6 3.5 4 10.1a.8.8 0 0 0 0 1.5l6 2.4 2.4 6a.8.8 0 0 0 1.5 0l6.6-16.6ZM10 14l5-5'],
    ];
    $items = array_filter($items, fn ($item) => isset($navigation[$item[0]]));
    $moreLinks = array_diff($navigation, array_column($items, 1));
@endphp

<nav class="home-mobile-nav grid min-[992px]:hidden" aria-label="{{ __('Main navigation') }}">
    @foreach($items as [$label, $anchor, $path])
        <a class="home-mobile-nav-link" href="{{ $anchor }}" @if($anchor === '#home') aria-current="page" @endif>
            <span class="home-mobile-nav-icon" aria-hidden="true">
                <svg class="size-[1.3125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                    <path d="{{ $path }}"/>
                </svg>
            </span>
            <span @class(['sr-only' => $anchor === '#home'])>{{ __($label) }}</span>
        </a>
    @endforeach
    @if($moreLinks !== [])
    <button type="button" class="home-mobile-nav-link cursor-pointer" data-home-more-open
        aria-haspopup="dialog" aria-controls="home-more" aria-expanded="false">
        <span class="home-mobile-nav-icon" aria-hidden="true">
            <svg class="size-[1.3125rem]" viewBox="0 0 24 24" fill="currentColor" focusable="false">
                <circle cx="5" cy="12" r="1.5"/>
                <circle cx="12" cy="12" r="1.5"/>
                <circle cx="19" cy="12" r="1.5"/>
            </svg>
        </span>
        <span>{{ __('More') }}</span>
    </button>
    @endif
</nav>

@if($moreLinks !== [])

<dialog id="home-more" class="home-more-sheet" aria-labelledby="home-more-title">
    <button type="button" class="home-more-handle" data-home-more-handle aria-label="{{ __('Close') }}">
        <span aria-hidden="true"></span>
    </button>
    <div class="flex items-center justify-between gap-4 pb-3">
        <h2 id="home-more-title" class="text-xl font-bold">{{ __('More') }}</h2>
        <form method="dialog">
            <button type="submit" class="home-nav-action grid size-10 cursor-pointer place-items-center" autofocus aria-label="{{ __('Close') }}">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </form>
    </div>
    <ul class="grid gap-2">
        @foreach($moreLinks as $label => $anchor)
            <li>
                <a class="home-nav-link flex min-h-12 items-center justify-between gap-3 bg-(--home-subtle)/60 text-sm font-bold" href="{{ $anchor }}">
                    {{ __($label) }}
                    <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            </li>
        @endforeach
    </ul>
</dialog>
@endif
