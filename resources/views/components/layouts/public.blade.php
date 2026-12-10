@props(['profile' => null, 'settings' => null, 'title' => 'Home', 'description' => null, 'canonical' => null, 'image' => null, 'type' => 'website', 'variant' => 'default', 'recentPosts' => []])
@php
    $isHome = $variant === 'home';
    $homeContainer = 'mx-auto w-[calc(100%-24px)] min-[576px]:max-w-[516px] min-[768px]:max-w-[696px] min-[992px]:max-w-[936px] min-[1200px]:max-w-[1116px] min-[1400px]:max-w-[1296px]';
    $homeNavLink = 'rounded-lg px-2.5 py-2 transition-colors hover:bg-(--home-subtle) hover:text-(--home-focus)';
    $homeAction = 'inline-flex min-h-10 shrink-0 items-center justify-center rounded-lg border border-(--home-line) px-3 text-sm font-bold transition-colors hover:border-(--home-focus) hover:text-(--home-focus)';
    $homeFooterButton = 'group/network flex h-11 min-w-11 items-center justify-center rounded-full border border-(--home-line) bg-(--home-surface) px-0 text-(--home-text)
        shadow-[0_2px_5px_#0000000d] data-[active]:border-transparent data-[active]:bg-[#a78bfa] data-[active]:text-[#1a0636] data-[active]:shadow-[0_6px_14px_#7c3aed40]
        motion-safe:transition-[background-color,color,box-shadow,padding] motion-safe:duration-[400ms] motion-safe:ease-[cubic-bezier(.25,1,.5,1)] md:h-12 md:min-w-12 md:px-3 md:data-[active]:px-5';
    $homeFooterLabel = 'hidden max-w-0 overflow-hidden whitespace-nowrap text-sm font-bold opacity-0 ltr:-translate-x-2.5 rtl:translate-x-2.5
        motion-safe:transition-[max-width,opacity,translate,margin] motion-safe:duration-[400ms] motion-safe:ease-[cubic-bezier(.25,1,.5,1)]
        group-data-[active]/network:ms-2 group-data-[active]/network:max-w-[150px] group-data-[active]/network:translate-x-0 group-data-[active]/network:opacity-100 md:block';
    $footerNavigation = [
        'About' => \App\Support\PublicUrl::route('home').'#about',
        'Projects' => \App\Support\PublicUrl::route('projects.index'),
        'Articles' => \App\Support\PublicUrl::route('blog.index'),
        'Contact' => \App\Support\PublicUrl::route('home').'#contact',
        'Services' => \App\Support\PublicUrl::route('services.index'),
        'FAQ' => \App\Support\PublicUrl::route('faqs.index'),
    ];
    $footerNetworks = $footerSocialLinks->filter(fn ($link) => preg_match('/^https?:\/\//i', $link->url));
    $darkThemeColor = $isHome ? '#0f051d' : '#111719';
    $lightThemeColor = $isHome ? '#f9f5ff' : '#f7f8fa';
    $siteName = $settings?->publicText('site_name') ?: ($profile?->publicText('full_name') ?: (app()->getLocale() === 'fa' ? __('Portfolio') : 'Amir Abbas Afshar'));
    $pageTitle = $title.' · '.$siteName;
    $pageDescription = \Illuminate\Support\Str::limit(strip_tags($description ?: ($settings?->publicText('default_seo_description') ?: __('Portfolio of Amir Abbas Afshar, a full-stack developer specializing in PHP and Laravel.'))), 160, '…');
    $canonicalUrl = $canonical ?: url()->current();
    $languageAlternates = \App\Support\PublicUrl::alternates();
    $sharingImage = $image ?: (($settings?->og_image_path && \Illuminate\Support\Facades\Storage::disk('site_assets')->exists($settings->og_image_path) && in_array(\Illuminate\Support\Facades\Storage::disk('site_assets')->mimeType($settings->og_image_path), ['image/jpeg', 'image/png', 'image/webp'], true)) ? route('site.sharing-image') : null);
@endphp
<!doctype html>
<html data-theme="dark" lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}" @if($isHome) class="has-[#contact-dialog[open]]:overflow-hidden has-[#home-menu[open]]:overflow-hidden" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $darkThemeColor }}" data-dark="{{ $darkThemeColor }}" data-light="{{ $lightThemeColor }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @foreach($languageAlternates as $locale => $url)<link rel="alternate" hreflang="{{ $locale }}" href="{{ $url }}">@endforeach
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    @if($sharingImage)<meta property="og:image" content="{{ $sharingImage }}">@endif
    <meta name="twitter:card" content="{{ $sharingImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    @if($sharingImage)<meta name="twitter:image" content="{{ $sharingImage }}">@endif
    <script>
        (() => {
            let theme = 'dark';
            try { theme = localStorage.getItem('portfolio-theme') === 'light' ? 'light' : 'dark'; } catch {}
            document.documentElement.dataset.theme = theme;
            const themeColor = document.querySelector('meta[name="theme-color"]');
            themeColor.content = themeColor.dataset[theme];
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class([
    'min-h-screen antialiased',
    'bg-canvas text-paper' => ! $isHome,
    'bg-(--home-canvas) bg-none text-(--home-text)
     [--home-canvas:#0f051d] [--home-surface:#1e1135] [--home-subtle:#2e1065] [--home-line:#3b0764]
     [--home-text:#f3e8ff] [--home-muted:#c4b5d8] [--home-focus:#a78bfa] [--home-primary:#7c3aed]
     [html[data-theme=light]_&]:[--home-canvas:#f9f5ff] [html[data-theme=light]_&]:[--home-surface:#fff]
     [html[data-theme=light]_&]:[--home-subtle:#ede3ff] [html[data-theme=light]_&]:[--home-line:#e9d5ff]
     [html[data-theme=light]_&]:[--home-text:#1a0636] [html[data-theme=light]_&]:[--home-muted:#55446c]
     [html[data-theme=light]_&]:[--home-focus:#6d28d9] [&_a:focus-visible]:outline-(--home-focus)
     [&_button:focus-visible]:outline-(--home-focus) [&_summary:focus-visible]:outline-(--home-focus)' => $isHome,
])>
    <a href="#main" class="{{ $isHome ? 'sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-(--home-surface) focus:px-4 focus:py-2' : 'skip-link' }}">{{ __('Skip to content') }}</a>
    <header @class([
        'sticky top-0 z-50',
        'site-header' => ! $isHome,
        'bg-(--home-surface) data-[scrolled]:bg-(--home-surface)/80 data-[scrolled]:shadow-lg data-[scrolled]:shadow-black/15 data-[scrolled]:backdrop-blur-xl motion-safe:transition-[translate,background-color,box-shadow] motion-safe:duration-[400ms] motion-safe:ease-[cubic-bezier(.16,1,.3,1)] [&[data-scroll-hidden]:not(:focus-within)]:-translate-y-full
         after:pointer-events-none after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-linear-to-r after:from-transparent after:via-violet-600 after:to-cyan-500/60' => $isHome,
    ]) @if($isHome) data-home-header @endif>
        <nav class="{{ $isHome ? 'relative mx-auto flex h-[72px] w-full max-w-[1440px] items-center justify-between gap-3 px-4 sm:px-6' : 'site-container site-header-inner' }}" aria-label="{{ __('Main navigation') }}">
            <a href="{{ \App\Support\PublicUrl::route('home') }}" class="{{ $isHome ? 'shrink-0' : 'site-brand' }}">
                <img src="{{ asset('images/logo.png') }}" alt="{{ $siteName }}" width="1774" height="887" class="{{ $isHome ? 'h-12 w-24 object-contain sm:h-14 sm:w-28' : 'h-16 w-32 object-contain sm:h-20 sm:w-40' }}">
            </a>
            <div class="{{ $isHome ? 'hidden min-w-0 flex-wrap items-center gap-x-0.5 text-sm text-(--home-text) min-[992px]:flex' : 'desktop-nav' }}">
                <a class="{{ $isHome ? $homeNavLink : 'nav-link' }}" href="{{ \App\Support\PublicUrl::route('home') }}#about">{{ __('About') }}</a>
                <a class="{{ $isHome ? $homeNavLink : 'nav-link' }}" href="{{ \App\Support\PublicUrl::route('home') }}#skills">{{ __('Skills') }}</a>
                <a class="{{ $isHome ? $homeNavLink : 'nav-link' }}" href="{{ \App\Support\PublicUrl::route('home') }}#experience">{{ __('Experience') }}</a>
                <a class="{{ $isHome ? $homeNavLink : 'nav-link' }}" href="{{ \App\Support\PublicUrl::route('projects.index') }}" @if(request()->routeIs('projects.*', 'en.projects.*')) aria-current="page" @endif>{{ __('Projects') }}</a>
                @if($isHome && count($recentPosts))
                    <div class="relative flex items-center gap-0.5" data-home-nav-group>
                        <a class="{{ $homeNavLink }}" href="{{ \App\Support\PublicUrl::route('blog.index') }}">{{ __('Articles') }}</a>
                        <details data-home-nav-disclosure>
                            <summary class="grid size-7 cursor-pointer list-none place-items-center rounded-md hover:bg-(--home-subtle) [&::-webkit-details-marker]:hidden" aria-label="{{ __('Latest articles') }}"><span aria-hidden="true">⌄</span></summary>
                            <div class="absolute start-0 top-full z-10 w-64 pt-2">
                                <ul class="grid gap-1 rounded-xl border border-(--home-line) bg-(--home-surface)/95 p-2 shadow-lg backdrop-blur-xl">
                                    @foreach($recentPosts as $post)
                                        <li><a class="{{ $homeNavLink }} block [overflow-wrap:anywhere]" href="{{ \App\Support\PublicUrl::route('blog.show', $post->slug) }}">{{ $post->publicText('title') }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </details>
                    </div>
                @else
                <a class="{{ $isHome ? $homeNavLink : 'nav-link' }}" href="{{ \App\Support\PublicUrl::route('blog.index') }}" @if(request()->routeIs('blog.*', 'en.blog.*')) aria-current="page" @endif>{{ __('Articles') }}</a>
                @endif
                <a class="{{ $isHome ? $homeNavLink : 'nav-link' }}" href="{{ \App\Support\PublicUrl::route('services.index') }}" @if(request()->routeIs('services.index', 'en.services.index')) aria-current="page" @endif>{{ __('Services') }}</a>
                <a class="{{ $isHome ? $homeNavLink : 'nav-link' }}" href="{{ \App\Support\PublicUrl::route('faqs.index') }}" @if(request()->routeIs('faqs.index', 'en.faqs.index')) aria-current="page" @endif>{{ __('FAQ') }}</a>
                <a class="{{ $isHome ? $homeNavLink : 'nav-link' }}" href="{{ \App\Support\PublicUrl::route('home') }}#contact">{{ __('Contact') }}</a>
            </div>
            <div class="{{ $isHome ? 'flex shrink-0 items-center gap-2' : 'header-actions' }}">
                <button type="button" class="{{ $isHome ? 'grid size-10 shrink-0 cursor-pointer place-items-center rounded-lg bg-(--home-primary) text-lg text-white hover:bg-violet-700 [&[hidden]]:hidden' : 'theme-toggle' }}" data-theme-toggle aria-label="{{ __('Light mode') }}" aria-pressed="false" data-light-label="{{ __('Light mode') }}" data-dark-label="{{ __('Dark mode') }}" hidden>
                    <span class="{{ $isHome ? '[html[data-theme=light]_&]:hidden' : 'theme-icon-light' }}" aria-hidden="true">☀</span>
                    <span class="{{ $isHome ? 'hidden [html[data-theme=light]_&]:inline' : 'theme-icon-dark' }}" aria-hidden="true">☾</span>
                </button>
                <a class="{{ $isHome ? $homeAction.' max-sm:hidden bg-(--home-primary) text-white hover:bg-violet-700 hover:text-white' : 'header-contact' }}" href="{{ \App\Support\PublicUrl::route('home') }}#contact">{{ __('Get in touch') }}</a>
                <a class="{{ $isHome ? $homeAction.' max-[992px]:hidden' : 'language-link hidden md:inline-flex' }}" href="{{ \App\Support\PublicUrl::alternate() }}" lang="{{ app()->getLocale() === 'fa' ? 'en' : 'fa' }}" hreflang="{{ app()->getLocale() === 'fa' ? 'en' : 'fa' }}">{{ app()->getLocale() === 'fa' ? 'EN' : 'فا' }}</a>
                @if($isHome)
                    <button type="button" class="{{ $homeAction }} gap-2 min-[992px]:hidden" data-home-menu-open aria-haspopup="dialog" aria-controls="home-menu" aria-expanded="false">
                        <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        {{ __('Menu') }}
                    </button>
                    <dialog id="home-menu" aria-labelledby="home-menu-title" class="fixed inset-y-0 start-auto end-0 m-0 h-dvh max-h-none w-[min(90vw,365px)] max-w-none
                        translate-x-full overflow-y-auto border-s border-(--home-line) bg-(--home-surface)/90 p-5 backdrop-blur-xl text-(--home-text) shadow-2xl
                        backdrop:bg-black/60 open:translate-x-0 rtl:-translate-x-full rtl:open:translate-x-0
                        motion-safe:transition-[translate,display,overlay] motion-safe:transition-discrete motion-safe:duration-300 motion-safe:ease-[cubic-bezier(.32,.72,0,1)]
                        motion-safe:starting:open:translate-x-full motion-safe:rtl:starting:open:-translate-x-full">
                        <div class="mb-5 flex items-center justify-between gap-4 border-b border-(--home-line) pb-4">
                            <h2 id="home-menu-title" class="text-xl font-bold">{{ __('Menu') }}</h2>
                            <form method="dialog"><button class="{{ $homeAction }}" autofocus aria-label="{{ __('Close') }}"><span aria-hidden="true">×</span></button></form>
                        </div>
                        <div class="grid gap-1 [&>a]:block [&>a]:rounded-lg [&>a]:px-3 [&>a]:py-2.5 [&>a:hover]:bg-(--home-subtle)">
                @else
                    <details class="mobile-menu relative">
                        <summary>{{ __('Menu') }}</summary>
                        <div class="mobile-menu-panel">
                @endif
                    <a href="{{ \App\Support\PublicUrl::route('home') }}#about">{{ __('About') }}</a>
                    <a href="{{ \App\Support\PublicUrl::route('home') }}#skills">{{ __('Skills') }}</a>
                    <a href="{{ \App\Support\PublicUrl::route('home') }}#experience">{{ __('Experience') }}</a>
                    <a href="{{ \App\Support\PublicUrl::route('projects.index') }}">{{ __('Projects') }}</a>
                    <a href="{{ \App\Support\PublicUrl::route('blog.index') }}">{{ __('Articles') }}</a>
                    <a href="{{ \App\Support\PublicUrl::route('services.index') }}">{{ __('Services') }}</a>
                    <a href="{{ \App\Support\PublicUrl::route('faqs.index') }}">{{ __('FAQ') }}</a>
                    <a href="{{ \App\Support\PublicUrl::route('home') }}#contact">{{ __('Contact') }}</a>
                    <a href="{{ \App\Support\PublicUrl::alternate() }}" lang="{{ app()->getLocale() === 'fa' ? 'en' : 'fa' }}" hreflang="{{ app()->getLocale() === 'fa' ? 'en' : 'fa' }}">{{ app()->getLocale() === 'fa' ? 'English' : 'فارسی' }}</a>
                        </div>
                @if($isHome)
                    </dialog>
                @else
                    </details>
                @endif
            </div>
        </nav>
    </header>
    <main id="main" @if($isHome) class="{{ $homeContainer }}" @endif>{{ $slot }}</main>
    <footer class="{{ $isHome ? 'mt-8 sm:mt-10' : 'site-footer py-10 sm:py-14' }}">
        <div class="{{ $isHome ? $homeContainer.' grid pt-8 md:grid-cols-[2fr_1fr] md:gap-x-5 md:pt-12' : 'site-container grid gap-8 sm:grid-cols-3 sm:items-start' }}">
            <div class="{{ $isHome ? 'min-w-0 max-md:text-center' : '' }}">
                <a href="{{ \App\Support\PublicUrl::route('home') }}" class="{{ $isHome ? 'inline-flex' : 'site-brand inline-flex' }}">
                    <img src="{{ asset('images/logo.png') }}" alt="{{ $siteName }}" width="1774" height="887" class="{{ $isHome ? 'h-[58px] w-[150px] object-contain md:ltr:object-left md:rtl:object-right' : 'h-20 w-40 object-contain' }}" loading="lazy">
                </a>
                <p class="{{ $isHome ? 'mt-2 text-sm font-bold text-(--home-text)' : 'mt-3 max-w-xs text-sm leading-6 text-muted' }}">{{ $profile?->publicText('title') ?: __('Full-Stack Developer') }}</p>
                @if($isHome && $profile?->publicText('introduction'))
                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-(--home-muted) [overflow-wrap:anywhere] md:text-base">{{ $profile->publicText('introduction') }}</p>
                @endif
                @if($isHome)</div>@endif
                @if($isHome)<div class="relative isolate order-3 mt-10 py-3 md:col-span-2 md:mt-12">@endif
                    <ul class="{{ $isHome ? 'flex flex-wrap items-center justify-center gap-4' : 'mt-4 flex flex-wrap gap-2' }}"
                        aria-label="{{ __('Social links') }}" @if($isHome) data-footer-socials @endif>
                        @foreach($footerNetworks as $link)
                            <li>
                                <a class="{{ $isHome ? $homeFooterButton : 'contact-social' }}" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                                    aria-label="{{ $link->publicText('label') }}" title="{{ $link->publicText('label') }}" @if($isHome && $loop->first) data-active @endif>
                                    <x-contact-icon :url="$link->url" :icon="$link->icon_key" />
                                    @if($isHome)<span class="{{ $homeFooterLabel }}" aria-hidden="true">{{ $link->publicText('label') }}</span>@endif
                                </a>
                            </li>
                        @endforeach
                        @if($profile?->contact_email)
                            <li>
                                <a class="{{ $isHome ? $homeFooterButton : 'contact-social' }}" href="mailto:{{ $profile->contact_email }}" aria-label="{{ __('Or email') }}"
                                    title="{{ $profile->contact_email }}" @if($isHome && $footerNetworks->isEmpty()) data-active @endif>
                                    <x-contact-icon :url="'mailto:'.$profile->contact_email" />
                                    @if($isHome)<span class="{{ $homeFooterLabel }}" aria-hidden="true">{{ __('Or email') }}</span>@endif
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @if($isHome)
                <nav class="order-2 mt-7 grid justify-items-center gap-4 md:mt-2" aria-label="{{ __('Footer navigation') }}">
                    <div class="flex flex-wrap justify-center gap-7 md:gap-9">
                        @foreach(['Contact', 'Projects'] as $label)
                            <a @class([
                                'group/tile relative isolate flex min-h-32 w-24 flex-col items-center justify-center gap-2 overflow-hidden rounded-xl border border-white/15 p-2 text-center text-sm font-bold text-white shadow-lg
                                 motion-safe:transition-[translate,box-shadow] motion-safe:duration-200 motion-safe:hover:-translate-y-0.5 hover:shadow-xl
                                 before:absolute before:inset-0 before:-z-10 before:bg-[repeating-radial-gradient(circle_at_50%_35%,transparent_0_8px,#ffffff17_9px_10px)]',
                                'bg-linear-to-br from-violet-600 to-violet-950 shadow-violet-950/25' => $label === 'Contact',
                                'bg-linear-to-br from-emerald-700 to-teal-950 shadow-emerald-950/25' => $label === 'Projects',
                            ]) href="{{ $footerNavigation[$label] }}">
                                <span class="grid size-12 place-items-center rounded-xl border border-white/20 bg-white/15 shadow-md
                                    motion-safe:transition-transform motion-safe:duration-200 motion-safe:group-hover/tile:-rotate-6 motion-safe:group-hover/tile:scale-105" aria-hidden="true">
                                    @if($label === 'Contact')
                                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H4l1.5-3.5A8.5 8.5 0 1 1 21 11.5Z"/><path d="M9 10h7m-7 4h5"/></svg>
                                    @else
                                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="14" rx="2"/><path d="M8 6V4h8v2M3 11h18m-10 0v2h2v-2"/></svg>
                                    @endif
                                </span>
                                {{ __($label) }}
                            </a>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap justify-center gap-x-4 gap-y-2 text-xs font-medium text-(--home-muted)">
                        @foreach(['About', 'Articles', 'Services', 'FAQ'] as $label)
                            <a class="rounded-sm underline-offset-4 transition-colors hover:text-(--home-focus) hover:underline" href="{{ $footerNavigation[$label] }}">{{ __($label) }}</a>
                        @endforeach
                    </div>
                </nav>
            @else
                <nav class="flex flex-col gap-3" aria-label="{{ __('Footer navigation') }}">
                    @foreach($footerNavigation as $label => $href)
                        <a class="footer-link" href="{{ $href }}">{{ __($label) }}</a>
                    @endforeach
                </nav>
            @endif
            @if($isHome)
                <div class="pointer-events-none relative order-4 mt-6 h-px bg-linear-to-r from-transparent via-(--home-focus)/75 to-transparent md:col-span-2" aria-hidden="true" data-footer-bubbles>
                    @foreach ([
                        ['left-[14%] size-2.5', 3800, 0],
                        ['left-[28%] size-1.5', 4800, 1400],
                        ['left-[46%] size-3.5', 4200, 600],
                        ['left-[62%] size-2', 5200, 2200],
                        ['left-[76%] size-3', 4000, 1100],
                        ['left-[88%] size-[5px]', 4600, 2800],
                        ['left-[8%] size-[9px]', 4500, 3300],
                    ] as [$placement, $duration, $delay])
                        <span class="absolute bottom-0 rounded-full bg-(--home-focus) opacity-0 {{ $placement }}"
                            data-duration="{{ $duration }}" data-delay="{{ $delay }}"></span>
                    @endforeach
                </div>
                <div class="order-5 flex flex-col items-center justify-center gap-2 py-4 text-center text-[13px] text-(--home-muted) md:col-span-2 md:flex-row md:gap-4">
                    <p class="[overflow-wrap:anywhere]">© {{ date('Y') }} {{ $siteName }}</p>
                    <a class="group/top inline-flex items-center gap-1.5 rounded px-2 py-1 transition-colors hover:text-(--home-focus) md:border-s md:border-(--home-line) md:ps-4"
                        href="#main">{{ __('Back to top') }} <span class="motion-safe:transition-transform motion-safe:group-hover/top:-translate-y-0.5" aria-hidden="true">↑</span></a>
                </div>
            @else
                <div class="sm:text-end">
                    <a class="button-secondary" href="#main">{{ __('Back to top') }} <span aria-hidden="true">↑</span></a>
                    <p class="mt-5 text-xs text-muted">© {{ date('Y') }} {{ $siteName }}</p>
                </div>
            @endif
        </div>
    </footer>
</body>
</html>
