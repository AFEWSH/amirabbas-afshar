@php
    $heroName = $profile?->publicText('full_name') ?: (app()->getLocale() === 'fa' ? __('Portfolio') : 'Amir Abbas Afshar');
    $workStatus = $profile?->work_status;
    $workStatusLabel = \App\Models\Profile::WORK_STATUSES[$workStatus] ?? null;
    $workStatusDisplay = match ($workStatus) {
        'available' => 'Open to work',
        'employed' => 'Currently employed',
        'freelance' => 'Open to freelance',
        'unavailable' => 'Unavailable',
        default => null,
    };
    $workStatusColor = match ($workStatus) {
        'available' => 'text-emerald-300',
        'employed' => 'text-sky-300',
        'freelance' => 'text-amber-300',
        default => 'text-home-accent-300',
    };
    $heroSkills = $skillCategories->flatMap(fn ($category) => $category->skills)->take(4);
    $sectionTitle = 'home-heading-shimmer text-[clamp(2rem,4vw,3.125rem)] font-extrabold leading-tight text-balance';
    $primaryButton = 'inline-flex min-h-[50px] cursor-pointer items-center justify-center gap-2 rounded-full bg-home-highlight px-6 py-3 text-center text-sm font-bold text-home-on-highlight transition-[background-color,translate] duration-(--home-hover-duration) hover:bg-home-accent-300 motion-safe:hover:-translate-y-0.5 active:bg-home-accent-400';
    $socialArrow = 'absolute top-1/2 z-10 grid size-10 -translate-y-1/2 cursor-pointer place-items-center rounded-full border border-(--home-line) bg-(--home-surface) text-(--home-text) transition-colors duration-(--home-hover-duration) hover:border-(--home-focus) hover:text-(--home-focus) disabled:cursor-default disabled:opacity-35 [&[hidden]]:hidden sm:size-12';
    $secondaryButton = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-(--home-line) bg-(--home-surface) px-5 py-2 text-center text-sm font-bold text-(--home-text) transition-colors duration-(--home-hover-duration) hover:border-(--home-focus) hover:text-(--home-focus)';
    $contactLabel = 'mb-1.5 block text-sm font-bold';
    $contactInput = 'w-full rounded-xl border border-(--home-line) bg-(--home-canvas) px-4 py-3 text-(--home-text) focus:border-(--home-focus) focus:outline-2 focus:outline-offset-2 focus:outline-(--home-focus) aria-invalid:border-red-500';
    $contactLink = 'group/social relative isolate grid min-h-[76px] grid-cols-[44px_minmax(0,1fr)_20px] items-center gap-3.5 overflow-hidden rounded-[18px] rtl:bg-linear-135 ltr:bg-linear-225 px-5 py-4 text-white
        shadow-[0_8px_20px_#0000001a] transition-shadow duration-(--home-hover-duration) hover:shadow-[0_14px_30px_#00000033] focus-visible:shadow-[0_14px_30px_#00000033]
        motion-safe:transition-[translate,box-shadow] motion-safe:hover:-translate-y-1
        after:pointer-events-none after:absolute after:-top-[45px] after:-end-[35px] after:-z-10 after:size-[140px] after:rounded-full after:bg-white/15
        motion-safe:after:transition-transform motion-safe:after:duration-(--home-hover-duration) motion-safe:after:ease-[cubic-bezier(.25,1,.5,1)] motion-safe:hover:after:transform-[rotate(15deg)_scale(1.35)]';
    $statementTopics = [__('modern interfaces'), __('efficient code'), __('digital experiences')];
    $networkLinks = $socialLinks->filter(fn ($link) => preg_match('/^https?:\/\//i', $link->url))->values();
    $initialSocialPreview = $socialPreviews->count() > 2 ? 1 : 0;
    $contactLinks = $networkLinks->where('show_above_footer', true);
@endphp

@php
    $aboutContent = collect(['approach', 'background', 'expertise', 'interests'])
        ->map(fn ($field) => $profile?->publicText($field))
        ->first(fn ($text) => filled($text));
    $visibleHomeSections = array_filter([
        'Home' => true,
        'About' => filled($aboutContent) || $resumes->isNotEmpty(),
        'Projects' => $featuredProjects->isNotEmpty(),
        'Services' => $services->isNotEmpty(),
        'Experience' => $workExperiences->isNotEmpty(),
        'Articles' => $latestPosts->isNotEmpty(),
        'FAQ' => $faqs->isNotEmpty(),
        'Contact' => true,
    ]);
@endphp

<x-layouts.public variant="home" :visible-home-sections="$visibleHomeSections" :title="__('Home')" :profile="$profile" :description="$profile?->publicText('introduction') ?: null" :canonical="\App\Support\PublicUrl::route('home')">
    <section id="home" aria-labelledby="home-title">
        <div class="relative isolate flex h-[min(112vw,440px)] items-end justify-center min-[768px]:h-[715px] min-[1200px]:max-[1400px]:h-[877px]">
            @if(app()->isLocale('fa'))
                <h1 id="home-title" class="home-hero-greeting home-heading-shimmer pointer-events-none absolute inset-x-0 select-none text-center font-bold" aria-label="سلام من افشار هستم">
                    <span class="block [font-variation-settings:normal]">سلام <span class='[font-variation-settings:"KASH"_90]'>من</span></span>
                    <span class="block">افشار هستم</span>
                </h1>
            @else
                <h1 id="home-title" class="home-hero-greeting home-heading-shimmer pointer-events-none absolute inset-x-0 select-none text-center font-bold" aria-label="سلام من افشار هستم">
                    <span class="block [font-variation-settings:normal]">hi <span class='[font-variation-settings:"KASH"_90]'>i am</span></span>
                    <span class="flex gap-48 justify-center">
                    <span class="ml-[170px]">af</span>
                    <span>shar</span>
                    </span>
                </h1>
            @endif
            <div class="pointer-events-none relative z-10 w-full max-w-[600px]" aria-hidden="true">
                <img src="{{ asset('images/illustrations/hero-portrait.png') }}" class="home-hero-portrait aspect-square size-full object-contain" alt="" width="1254" height="1254" fetchpriority="high" decoding="async">
            </div>
            @if($workStatusLabel)
                <div data-work-status class="pointer-events-none absolute bottom-[20%] left-[3%] z-0 size-[clamp(9.5rem,25vw,13rem)] min-[768px]:bottom-[7%] min-[768px]:left-[calc(50%-23rem)]" aria-hidden="true">
                    <span class="absolute inset-[-8%] rounded-full bg-home-accent-600/20 blur-2xl"></span>
                    <span class="absolute inset-0 rounded-full border border-home-accent-300/25 bg-[conic-gradient(from_30deg,color-mix(in_oklab,var(--color-home-highlight)_33.33%,transparent),transparent_20%,color-mix(in_oklab,var(--color-home-glow)_40.0%,transparent)_38%,transparent_60%,color-mix(in_oklab,var(--color-home-primary)_53.33%,transparent)_85%,color-mix(in_oklab,var(--color-home-highlight)_33.33%,transparent))] motion-safe:animate-spin motion-safe:[animation-duration:24s]"></span>
                    <span class="absolute inset-[3%] rounded-full bg-[radial-gradient(circle_at_32%_22%,var(--color-home-status-light),var(--color-home-status-mid)_48%,var(--color-home-status-dark)_85%)] shadow-[inset_0_1px_1px_#ffffff70,0_14px_45px_color-mix(in_oklab,var(--color-home-status-shadow)_66.67%,transparent)]"></span>
                    <span class="absolute inset-[7%] rounded-full border border-white/20"></span>
                    <span class="absolute inset-[11%] rounded-full border border-dashed border-home-accent-200/35 motion-safe:animate-spin motion-safe:[animation-duration:35s] motion-safe:[animation-direction:reverse]"></span>
                    <span class="absolute inset-[19%] rounded-full bg-[radial-gradient(circle_at_30%_15%,#ffffff18,transparent_65%)]"></span>
                    <span class="absolute inset-0 motion-safe:animate-spin motion-safe:[animation-duration:18s]"><span class="absolute left-1/2 top-0 size-1.5 rounded-full bg-home-accent-100 shadow-[0_0_12px_3px_var(--color-home-glow)]"></span></span>
                </div>
                <div class="pointer-events-none absolute bottom-[20%] left-[3%] z-20 flex size-[clamp(9.5rem,25vw,13rem)] flex-col items-center justify-center px-6 text-center text-home-accent-50 min-[768px]:bottom-[7%] min-[768px]:left-[calc(50%-23rem)]">
                    <span class="mb-3 size-1.5 rounded-full bg-current {{ $workStatusColor }} shadow-[0_0_12px_currentColor]" aria-hidden="true"></span>
                    <strong lang="en" dir="ltr" aria-hidden="true" class="max-w-[8rem] font-[Georgia,serif] text-[clamp(1.05rem,2.4vw,1.55rem)] leading-[1.05] font-normal tracking-[-0.035em] italic text-balance drop-shadow-[0_2px_5px_var(--color-home-status-ink)]">{{ $workStatusDisplay }}</strong>
                    <span class="sr-only">{{ __('Work status') }}: {{ __($workStatusLabel) }}</span>
                    <span class="mt-3 h-px w-8 bg-linear-to-r from-transparent via-home-accent-200/80 to-transparent" aria-hidden="true"></span>
                </div>
            @endif
        </div>

        @if($heroSkills->isNotEmpty())
            <ul class="relative z-20 mx-auto -mt-[35px] grid w-[calc(100%-20px)] max-w-[1140px] gap-2 min-[768px]:grid-cols-2" aria-label="{{ __('Skills') }}">
                @foreach($heroSkills as $skill)
                    <li class="flex min-h-[106px] min-w-0 items-center gap-5 rounded-[10px] border border-(--home-line) bg-(--home-surface) px-6 py-5 motion-safe:transition-transform motion-safe:duration-(--home-hover-duration) motion-safe:hover:-translate-y-1">
                        @if($skill->percentage !== null)
                            <span class="grid size-14 shrink-0 place-items-center rounded-full bg-[conic-gradient(var(--color-home-highlight)_var(--skill-percentage),var(--color-home-dark-line)_0)]" style="--skill-percentage: {{ $skill->percentage }}%">
                                <span class="grid size-[46px] place-items-center rounded-full bg-(--home-surface) text-xs font-bold" dir="ltr">{{ $skill->percentage }}%</span>
                            </span>
                        @endif
                        <div class="min-w-0">
                            <strong class="block text-sm [overflow-wrap:anywhere]" dir="auto">{{ $skill->publicText('name') }}</strong>
                            <small class="mt-1 block text-xs font-bold text-(--home-focus)">{{ __(ucfirst($skill->proficiency)) }}</small>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <div class="mt-[clamp(5rem,10vw,8rem)] grid min-w-0 grid-cols-1 gap-[clamp(5rem,10vw,8rem)]">
        @if(isset($visibleHomeSections['About']))
        <section id="about" class="mx-auto w-full max-w-[1140px] text-center" aria-labelledby="about-title">
            <div class="mx-auto max-w-[57rem]">
                <h2 id="about-title" class="{{ $sectionTitle }}">{{ __('About me') }}</h2>
                <div class="mx-auto mt-7 space-y-3 text-[clamp(1rem,2.1vw,1.5rem)] leading-[1.8] text-(--home-about-text,var(--home-muted)) [overflow-wrap:anywhere] [&_[data-lit]]:text-(--home-about-lit,var(--home-text)) [&_[data-reveal-word]]:transition-colors [&_[data-reveal-word]]:duration-200" data-about-reveal>
                    @if(filled($aboutContent))
                        <p class="whitespace-pre-line">{{ $aboutContent }}</p>
                    @endif
                </div>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    @if(isset($visibleHomeSections['Experience']))
                    <a class="home-about-action home-about-action-primary" href="#experience">
                        {{ __('Work experience') }}
                        <span class="home-about-action-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14m-5-5 5 5 5-5"/></svg>
                        </span>
                    </a>
                    @endif
                    @foreach($resumes as $resume)
                        <a class="home-about-action home-about-action-secondary" href="{{ route('resume.download', $resume->language) }}">
                            {{ __('Download resume') }}
                            <span class="home-about-action-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v11m-4-4 4 4 4-4M5 15v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/></svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        @if($galleryImages->isNotEmpty())
            <section class="min-w-0" aria-labelledby="gallery-title">
                <div class="relative mb-5 flex min-h-8 items-center justify-center">
{{--                    <h2 class="home-heading-shimmer px-10 text-center text-xs text-(--home-muted)" id="gallery-title">{{ __('Project gallery') }}</h2>--}}
                    <button type="button" class="group absolute end-0 grid size-8 cursor-pointer place-items-center rounded-lg border border-(--home-line) bg-(--home-surface) text-(--home-focus) transition-colors duration-(--home-hover-duration) hover:border-(--home-focus) [&[hidden]]:hidden"
                        aria-label="{{ app()->getLocale() === 'fa' ? 'توقف حرکت گالری' : 'Pause gallery animation' }}" aria-pressed="false" data-gallery-pause hidden>
                        <svg aria-hidden="true" class="size-4 group-aria-pressed:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 5v14m6-14v14"/></svg>
                        <svg aria-hidden="true" class="hidden size-4 group-aria-pressed:block" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                    </button>
                </div>
                <div class="grid grid-cols-1 gap-[70px] overflow-clip" dir="ltr" data-home-gallery>
                    @foreach ([$galleryImages, $galleryImages->reverse()] as $row)
                        <div class="flex w-max motion-reduce:odd:-translate-x-[5%] motion-reduce:even:-translate-x-[14%]" data-gallery-track @if($loop->even) data-gallery-reverse @endif>
                            @for ($repeat = 0; $repeat < 2; $repeat++)
                                <div class="flex shrink-0 gap-4 pe-4 min-[768px]:gap-8 min-[768px]:pe-8 min-[1025px]:gap-[70px] min-[1025px]:pe-[70px]" @if($repeat !== 0 || $loop->even) aria-hidden="true" @endif>
                                    @foreach ($row as $image)
                                        <div class="h-[150px] w-[220px] shrink-0 overflow-hidden rounded-xl border border-white/15 bg-[#16131d] text-white grayscale transition-[filter,border-color] duration-(--home-hover-duration) hover:border-home-accent-400 hover:grayscale-0 min-[768px]:h-[200px] min-[768px]:w-[300px] min-[1025px]:h-[260px] min-[1025px]:w-[482px]">
                                            <img class="size-full object-cover" src="{{ route('project-images.show', $image) }}" alt="{{ $image->publicText('alt_text') ?: $image->alt_text }}" loading="lazy" decoding="async">
                                        </div>
                                    @endforeach
                                </div>
                            @endfor
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if(isset($visibleHomeSections['Projects']))
        <section id="projects" class="mx-auto w-[calc(100%-20px)] max-w-[1140px] min-w-0" aria-labelledby="projects-title">
            <div class="mb-8 grid justify-items-center gap-4 text-center">
                <div>
{{--                    <p class="flex items-center justify-center gap-2 text-xs font-bold tracking-wide text-(--home-focus)">{{ __('Selected work') }}</p>--}}
                    <h2 id="projects-title" class="{{ $sectionTitle }}">{{ __('Projects') }}</h2>
{{--                    <p class="mt-2 text-(--home-muted)">{{ __('A few selected projects') }}</p>--}}
                </div>
{{--                <a class="{{ $secondaryButton }}" href="{{ \App\Support\PublicUrl::route('projects.index') }}">{{ __('All projects') }} <span aria-hidden="true">{{ app()->getLocale() === 'fa' ? '←' : '→' }}</span></a>--}}
            </div>
                <div class="group/grid isolate grid min-w-0 gap-8 pb-1" data-featured-projects>@foreach($featuredProjects as $project)<x-project-card :project="$project" variant="featured" />@endforeach</div>
        </section>
        @endif

        @if(isset($visibleHomeSections['Services']))
        <section id="services" class="mx-auto w-full max-w-[1140px] min-w-0" aria-labelledby="services-title">
            <header class="mb-8 text-center"><h2 id="services-title" class="{{ $sectionTitle }}">{{ __('My services') }}</h2></header>
            <div>
                @foreach($services as $service)
                    <article>
                        <a class="{{ $loop->first ? 'border-t' : '' }} home-service-link group/service relative grid min-w-0 grid-cols-[auto_minmax(0,1fr)] items-center gap-x-4 gap-y-3 overflow-hidden rounded-[14px] border-b border-(--home-line) px-4 py-6
                            transition-[background-color,translate] duration-(--home-hover-duration) ease-[cubic-bezier(.25,.46,.45,.94)] hover:bg-(--home-surface) focus-visible:bg-(--home-surface)
                            motion-safe:hover:-translate-x-1.5 focus-visible:outline-offset-[-3px] min-[768px]:grid-cols-[100px_minmax(0,1fr)_auto] min-[768px]:gap-x-5 min-[768px]:px-5 min-[768px]:py-7 [overflow-wrap:anywhere]"
                            href="{{ \App\Support\PublicUrl::route('services.index') }}#service-{{ $service->id }}">
                            <span class="self-start text-[clamp(2rem,5vw,4.5rem)] leading-none font-extrabold tabular-nums text-(--home-focus) motion-safe:transition-transform motion-safe:duration-(--home-hover-duration) motion-safe:ease-[cubic-bezier(.34,1.56,.64,1)]
                                motion-safe:group-hover/service:scale-[1.06] min-[768px]:self-center" dir="ltr" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="min-w-0 space-y-1">
                                <h3 class="text-[clamp(1.05rem,2vw,1.4rem)] font-extrabold transition-colors duration-(--home-hover-duration) group-hover/service:text-(--home-focus) group-focus-visible/service:text-(--home-focus)">{{ $service->publicText('name') }}</h3>
                                <p class="whitespace-pre-line text-(--home-muted)">{{ $service->publicText('description') }}</p>
                                @if($service->publicText('duration'))
                                    <p class="text-sm text-(--home-muted)">{{ __('Implementation duration') }} · {{ $service->publicText('duration') }}</p>
                                @endif
                            </div>
                            <span class="col-span-2 inline-flex min-h-9 w-fit max-w-full items-center rounded-full bg-(--home-primary) px-4 py-1.5 text-center text-sm font-bold text-white
                                shadow-[0_6px_16px_-6px_color-mix(in_srgb,var(--home-primary)_45%,transparent)]
                                motion-safe:transition-transform motion-safe:duration-(--home-hover-duration) motion-safe:ease-[cubic-bezier(.34,1.56,.64,1)] motion-safe:group-hover/service:scale-[1.05] min-[768px]:col-span-1 min-[768px]:max-w-48">
                                @if($service->publicText('price'))
                                    <span class="sr-only">{{ __('Price') }}</span>{{ $service->publicText('price') }}
                                @else
                                    {{ __('View service') }}
                                @endif
                            </span>
                        </a>
                    </article>
                @endforeach
            </div>
{{--            <a class="{{ $secondaryButton }} mx-auto mt-6 flex w-fit" href="{{ \App\Support\PublicUrl::route('services.index') }}">{{ __('All services') }}</a>--}}
        </section>
        @endif

        <aside class="mx-auto grid min-h-[clamp(10rem,16.5vw,15rem)] w-full max-w-[1140px] place-items-center rounded-[20px] border border-(--home-line) bg-white p-8 text-center text-[clamp(2rem,4vw,3.125rem)] leading-tight font-black text-balance text-home-on-highlight">
            <p class="sr-only">{{ __('We love to create.') }}</p>
            <p class="leading-[1.4]" aria-hidden="true">
                {{ __('We love to create') }}
                <span class="inline-grid max-w-full align-baseline text-home-accent-700" data-home-typewriter>
                    @foreach($statementTopics as $topic)
                        <span class="invisible [grid-area:1/1]" data-typewriter-topic>{{ $topic }}</span>
                    @endforeach
                    <span class="[grid-area:1/1]"><span data-typewriter-text>{{ $statementTopics[0] }}</span><span class="ms-0.5 inline-block h-[.85em] w-0.5 align-middle bg-home-accent-500 motion-safe:animate-pulse motion-safe:[animation-duration:800ms]"></span></span>
                </span>
                @if(app()->isLocale('fa')) علاقه‌مندیم. @endif
            </p>
        </aside>

        @if(isset($visibleHomeSections['Experience']))
        <section id="experience" class="mx-auto w-[calc(100%-20px)] max-w-[1140px] min-w-0" aria-labelledby="experience-title">
            <header class="mb-9 text-center md:mb-11">
                <h2 id="experience-title" class="home-heading-shimmer text-[clamp(2rem,4.5vw,3.125rem)] leading-[1.2] font-bold text-balance">{{ __('Work experience') }}</h2>
            </header>
            <div class="mx-auto max-w-[900px]">
                <div class="relative grid gap-7 md:gap-12 md:has-[article]:before:absolute md:has-[article]:before:inset-y-0 md:has-[article]:before:left-1/2 md:has-[article]:before:w-0.5 md:has-[article]:before:-translate-x-1/2 md:has-[article]:before:bg-(--home-focus)/30">
                    @foreach($workExperiences as $experience)
                        <article class="group/experience relative mx-auto w-[92%] min-w-0 md:mx-0 md:w-[calc(50%-2.5rem)] md:even:ms-auto">
                            <div class="absolute top-5 hidden size-10 place-items-center rounded-full border border-(--home-line) bg-(--home-surface) text-(--home-focus) shadow-sm md:grid md:group-odd/experience:end-[-3.75rem] md:group-even/experience:start-[-3.75rem]" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/></svg>
                            </div>
                            <div class="group/card rounded-[18px] border border-home-accent-400/30 bg-home-accent-800 px-5 py-5 text-white shadow-[0_10px_30px_#00000012] [overflow-wrap:anywhere] transition-[background-color,border-color,box-shadow,translate] duration-(--home-hover-duration) hover:border-home-accent-300/55 hover:bg-home-accent-900 hover:shadow-[0_20px_35px_#00000026] motion-safe:hover:-translate-y-2 sm:px-6 [html[data-theme=light]_&]:border-(--home-line) [html[data-theme=light]_&]:bg-(--home-surface) [html[data-theme=light]_&]:text-(--home-text) [html[data-theme=light]_&]:hover:border-(--home-focus)/45 [html[data-theme=light]_&]:hover:bg-home-accent-50" data-home-reveal>
                                <p class="mb-2 text-[0.8rem]/[1.5] font-semibold text-home-accent-100 transition-colors duration-(--home-hover-duration) group-hover/card:text-white [html[data-theme=light]_&]:text-(--home-focus) [html[data-theme=light]_&]:group-hover/card:text-home-accent-900">{{ $experience->start_date->locale(app()->getLocale())->isoFormat('MMM YYYY') }}@if($experience->is_current) – {{ __('Present') }} @elseif($experience->end_date) – {{ $experience->end_date->locale(app()->getLocale())->isoFormat('MMM YYYY') }} @endif</p>
                                <h3 class="mb-1.5 text-[1.3rem]/[1.2] font-bold">{{ $experience->publicText('job_title') }}</h3>
                                <p class="inline-block max-w-full border-b-2 border-current/30 pb-1 text-[0.85rem]/[1.5] font-medium text-white/85 [html[data-theme=light]_&]:text-(--home-muted)">{{ $experience->publicText('company') }}@if($experience->publicText('employment_type')) · {{ $experience->publicText('employment_type') }}@endif @if($experience->publicText('location')) · {{ $experience->publicText('location') }}@endif</p>
                                @foreach(['description', 'responsibilities', 'achievements'] as $field)
                                    @if($experience->publicText($field))<p class="mt-3 whitespace-pre-line text-[0.9rem]/[1.6] text-white/85 [html[data-theme=light]_&]:text-(--home-muted)">{{ $experience->publicText($field) }}</p>@endif
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
{{--                <div class="mt-12 grid gap-4 border-t border-(--home-line) pt-6">--}}
{{--                    <h3 class="mb-4 text-lg font-bold text-paper">{{ __('Education') }}</h3>--}}
{{--                    @forelse($educations as $education)--}}
{{--                        <article class="rounded-[20px] border border-(--home-line) bg-(--home-surface) p-5 [overflow-wrap:anywhere]">--}}
{{--                            <p class="text-sm text-(--home-muted)">@if($education->start_date){{ $education->start_date->locale(app()->getLocale())->isoFormat('YYYY') }}@if($education->end_date) – {{ $education->end_date->locale(app()->getLocale())->isoFormat('YYYY') }}@endif @endif</p>--}}
{{--                            <h4 class="mt-1 font-bold">{{ $education->publicText('institution') }}</h4>--}}
{{--                            @if($education->publicText('degree') || $education->publicText('field_of_study'))<p>{{ collect([$education->publicText('degree'), $education->publicText('field_of_study')])->filter()->join(' · ') }}</p>@endif--}}
{{--                            @if($education->publicText('description'))<p class="mt-2 text-sm leading-6 text-(--home-muted)">{{ $education->publicText('description') }}</p>@endif--}}
{{--                        </article>--}}
{{--                    @empty--}}
{{--                        <p class="text-sm text-(--home-muted)">{{ __('No education is listed yet.') }}</p>--}}
{{--                    @endforelse--}}
{{--                </div>--}}
            </div>
        </section>
        @endif

        @if($socialPreviews->isNotEmpty())
            <section class="mx-auto w-[calc(100%-20px)] max-w-[1140px] min-w-0" aria-labelledby="social-preview-title" data-social-carousel>
                <header class="mb-8 text-center">
                    <h2 id="social-preview-title" class="{{ $sectionTitle }}">{{ __('My social network') }}</h2>
                    <p class="mt-2 text-sm text-(--home-muted)">{{ __('Follow me on social media') }}</p>
                </header>
                <div class="relative isolate [--social-card-width:min(60vw,360px)] sm:[--social-card-width:min(68vw,360px)]">
                    <div class="mx-11 flex snap-x snap-mandatory items-center gap-5 overflow-x-auto px-[max(0px,calc((100%-var(--social-card-width))/2))] py-5 [scrollbar-width:none] sm:mx-14 sm:gap-9" data-social-track>
                        @foreach($socialPreviews as $link)
                            <a class="group relative w-(--social-card-width) shrink-0 snap-center rounded-[32px] p-1.5 opacity-65 blur-[1.4px] focus-visible:opacity-100 focus-visible:blur-none focus-visible:outline-2 focus-visible:outline-(--home-focus) data-[current]:z-10 data-[current]:opacity-100 data-[current]:blur-none motion-safe:not-data-[current]:scale-90"
                                href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link->publicText('label') }}" data-social-card @if($loop->index === $initialSocialPreview) data-current @endif>
                                <div class="relative isolate rounded-[32px] border border-(--home-line) bg-(--home-surface) p-2 shadow-xl
                                    before:pointer-events-none before:absolute before:inset-1 before:-z-10 before:rotate-5 before:rounded-[30px] before:border before:border-(--home-focus)/55 before:opacity-0 motion-safe:before:transition-opacity group-data-[current]:before:opacity-100">
                                    <img class="block aspect-[4/5] w-full rounded-[24px] border border-(--home-line) bg-(--home-canvas) object-contain" src="{{ route('social-link-images.show', $link, absolute: false) }}" alt="" width="360" height="450" loading="lazy" decoding="async">
                                </div>
                            </a>
                        @endforeach
                    </div>
                    @if($socialPreviews->count() > 1)
                        <button class="{{ $socialArrow }} start-0" type="button" aria-label="{{ __('Previous network') }}" data-social-prev hidden>
                            <svg class="size-5 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button class="{{ $socialArrow }} end-0" type="button" aria-label="{{ __('Next network') }}" data-social-next hidden>
                            <svg class="size-5 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                        </button>
                    @endif
                    <div class="pointer-events-none absolute inset-x-0 bottom-5 mx-auto w-(--social-card-width)" aria-hidden="true">
                        <div class="absolute bottom-0 left-[calc(100%+0.375rem)] isolate grid size-9 place-items-center  sm:left-[calc(100%+1rem)] sm:size-12">
                            @foreach($socialPreviews as $link)
                                <span class="absolute grid size-full place-items-center opacity-0 data-[current]:opacity-100 motion-safe:translate-y-1 motion-safe:scale-90 motion-safe:transition-[opacity,translate,scale] motion-safe:duration-300 motion-safe:ease-out motion-safe:data-[current]:translate-y-0 motion-safe:data-[current]:scale-100" data-social-icon @if($loop->index === $initialSocialPreview) data-current @endif>
                                    @if($link->carousel_icon_path)
                                        <img class="shadow-lg size-full object-contain" src="{{ route('social-link-icons.show', $link, absolute: false) }}" alt="" width="32" height="32" loading="lazy" decoding="async">
                                    @else
                                        <x-contact-icon :url="$link->url" :icon="$link->icon_key" />
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex justify-center">
                    <a class="{{ $primaryButton }} group min-w-36 shadow-lg" href="{{ $socialPreviews[$initialSocialPreview]->url }}" target="_blank" rel="noopener noreferrer" data-social-follow aria-label="{{ __('Follow') }} · {{ $socialPreviews[$initialSocialPreview]->publicText('label') }}">
                        <span class="grid size-6 place-items-center rounded-full bg-current/10 motion-safe:transition-transform motion-safe:duration-(--home-hover-duration) motion-safe:group-hover:rotate-90" aria-hidden="true">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                        <span data-social-follow-label>{{ __('Follow') }}</span>
                    </a>
                </div>
            </section>
        @endif

        @if(isset($visibleHomeSections['Articles']))
        <section id="articles" class="mx-auto w-[calc(100%-20px)] max-w-[1140px] min-w-0" aria-labelledby="articles-title">
            <header class="mb-8 text-center"><h2 id="articles-title" class="{{ $sectionTitle }}">{{ __('Latest articles') }}</h2></header>
                <div class="grid grid-cols-1 gap-6 min-[768px]:grid-cols-2 min-[1025px]:grid-cols-3">
                    @foreach($latestPosts as $post)
                        <article class="group relative min-w-0 motion-safe:transition-transform motion-safe:duration-(--home-hover-duration) motion-safe:hover:-translate-y-[5px]">
                            <a class="relative block aspect-square rounded-[26px] text-white" href="{{ \App\Support\PublicUrl::route('blog.show', $post->slug) }}" aria-labelledby="home-article-{{ $post->id }}">
                                <div class="relative size-full overflow-hidden rounded-[26px] bg-(--home-surface)
                                    [mask-image:radial-gradient(circle_at_calc(100%_-_27px)_calc(100%_-_27px),transparent_44px,#000_45px)]
                                    supports-[clip-path:shape(from_0_0,line_to_1px_1px,close)]:[mask-image:none]
                                    [clip-path:shape(from_0_0,line_to_100%_0,line_to_100%_calc(100%_-_74px),curve_to_calc(100%_-_12px)_calc(100%_-_62px)_with_100%_calc(100%_-_67px)_/_calc(100%_-_5px)_calc(100%_-_62px),line_to_calc(100%_-_35px)_calc(100%_-_62px),curve_to_calc(100%_-_62px)_calc(100%_-_35px)_with_calc(100%_-_50px)_calc(100%_-_62px)_/_calc(100%_-_62px)_calc(100%_-_50px),line_to_calc(100%_-_62px)_calc(100%_-_12px),curve_to_calc(100%_-_74px)_100%_with_calc(100%_-_62px)_calc(100%_-_5px)_/_calc(100%_-_67px)_100%,line_to_0_100%,close)]"
                                    data-article-media>
                                    @if($post->featured_image_path)
                                        <img class="size-full object-cover motion-safe:transition-transform motion-safe:duration-(--home-hover-duration) motion-safe:group-hover:scale-[1.06]" src="{{ route('blog-images.show', $post) }}" alt="{{ $post->publicText('featured_image_alt') ?? '' }}" width="1200" height="675" loading="lazy" decoding="async">
                                    @else
                                        @php
                                            $fallbackImage = ['about-code.webp', 'skills-stack.webp', 'hero-laptop.webp'][$loop->index % 3];
                                        @endphp
                                        <img class="size-full bg-[radial-gradient(ellipse,var(--home-subtle),var(--home-surface)_72%)] object-contain p-6 motion-safe:transition-transform motion-safe:duration-(--home-hover-duration) motion-safe:group-hover:scale-[1.06]" src="{{ asset('images/illustrations/'.$fallbackImage) }}" alt="" width="1024" height="683" loading="lazy" decoding="async">
                                    @endif
                                    <span class="absolute top-5 left-5 max-w-[calc(100%-40px)] rounded-full bg-home-dark-surface/90 px-3 py-1 text-xs font-bold text-home-accent-100 backdrop-blur-md" aria-hidden="true">{{ $post->category?->publicText('name') ?: __('Article') }}</span>
                                    <h3 id="home-article-{{ $post->id }}" class="absolute inset-0 grid place-content-center gap-2 bg-home-accent-950/75 px-12 text-center text-lg font-bold opacity-0 transition-opacity duration-(--home-hover-duration) group-hover:opacity-100 group-focus-within:opacity-100 [overflow-wrap:anywhere]">
                                        <span aria-hidden="true" class="text-3xl leading-none font-normal">+</span>{{ $post->publicText('title') }}
                                    </h3>
                                </div>
                                <span class="group/arrow absolute right-1 bottom-1 grid size-[52px] place-items-center rounded-full bg-home-strong text-2xl transition-[background-color,scale] duration-(--home-hover-duration) ease-[cubic-bezier(.34,1.56,.64,1)]
                                    group-hover:bg-home-accent-400 group-focus-within:bg-home-accent-400 motion-safe:group-hover:scale-[1.08]" aria-hidden="true" data-article-arrow>
                                    {{ app()->getLocale() === 'fa' ? '↖' : '↗' }}
                                    <span class="pointer-events-none absolute right-0 bottom-full mb-2 rounded-full bg-home-dark-surface px-3 py-1 text-xs whitespace-nowrap text-white opacity-0 transition-opacity duration-(--home-hover-duration) group-hover/arrow:opacity-100">{{ __('View article') }}</span>
                                </span>
                            </a>
                        </article>
                    @endforeach
                </div>
        </section>
        @endif

        @if(isset($visibleHomeSections['FAQ']))
        <section id="faqs" class="mx-auto w-[calc(100%-20px)] max-w-[1140px] min-w-0" aria-labelledby="faq-title">
            <div class="mb-8 text-center"><h2 id="faq-title" class="{{ $sectionTitle }}">{{ __('Frequently asked questions') }}</h2></div>
            <x-faq-list :faqs="$faqs" variant="home" :open-first="true" />
{{--            <a class="{{ $secondaryButton }} mx-auto mt-6 flex w-fit" href="{{ \App\Support\PublicUrl::route('faqs.index') }}">{{ __('All frequently asked questions') }}</a>--}}
        </section>
        @endif

{{--        <section id="skills" class="mx-auto grid w-[calc(100%-20px)] max-w-[1140px] items-center gap-7 rounded-[24px] border border-(--home-line) bg-(--home-surface) p-6 sm:p-9 min-[992px]:grid-cols-[1fr_0.65fr]" aria-labelledby="skills-title">--}}
{{--            <div class="min-w-0 min-[992px]:col-start-2 min-[992px]:row-start-1" aria-hidden="true">--}}
{{--                <img src="{{ asset('images/illustrations/skills-stack.webp') }}" class="mx-auto h-auto max-h-52 w-full object-contain min-[992px]:max-h-80" alt="" width="1024" height="936" loading="lazy" decoding="async">--}}
{{--            </div>--}}
{{--            <div class="min-w-0 min-[992px]:col-start-1 min-[992px]:row-start-1 [&>p:first-child]:justify-start">--}}
{{--                <p class="flex items-center justify-center gap-2 text-xs font-bold tracking-wide text-(--home-focus)">{{ __('Skills') }}</p>--}}
{{--                <h2 id="skills-title" class="{{ $sectionTitle }}">{{ __('Skills and technologies') }}</h2>--}}
{{--                <p class="mt-2 text-sm text-(--home-muted)">{{ __('Technical areas and tools') }}</p>--}}
{{--                @if($skillCategories->isEmpty())--}}
{{--                    <p class="{{ $emptyState }} mt-4">{{ __('No visible skills have been added yet.') }}</p>--}}
{{--                @else--}}
{{--                    <div class="mt-6 grid gap-4">--}}
{{--                        @foreach($skillCategories as $category)--}}
{{--                            <div class="[&>h3]:border-b [&>h3]:border-(--home-line) [&>h3]:pb-2 [&>h3]:font-bold [&>ul]:mt-3 [&>ul]:flex [&>ul]:flex-wrap [&>ul]:gap-2 [&_li]:flex [&_li]:min-w-0 [&_li]:flex-wrap [&_li]:items-center [&_li]:gap-2 [&_li]:rounded-lg [&_li]:bg-(--home-subtle) [&_li]:px-3 [&_li]:py-2 [&_li]:text-sm [&_li]:[overflow-wrap:anywhere]">--}}
{{--                                <h3>{{ $category->publicText('name') }}</h3>--}}
{{--                                <ul>--}}
{{--                                    @foreach($category->skills as $skill)--}}
{{--                                        <li><span>{{ $skill->publicText('name') }}</span><span class="rounded-full bg-(--home-surface) px-2 py-0.5 text-xs text-(--home-muted)">{{ __(ucfirst($skill->proficiency)) }}</span></li>--}}
{{--                                    @endforeach--}}
{{--                                </ul>--}}
{{--                            </div>--}}
{{--                        @endforeach--}}
{{--                    </div>--}}
{{--                @endif--}}
{{--            </div>--}}
{{--        </section>--}}

        <section id="contact" class="mx-auto w-[calc(100%-20px)] max-w-[1140px] min-w-0" aria-labelledby="contact-title">
            <div class="grid justify-items-center gap-3 rounded-[24px] border border-(--home-line) bg-(--home-surface) px-5 py-10 text-center sm:px-8 sm:py-[50px]">
                @if($workStatusLabel)
                    <p class="inline-flex items-center gap-2 rounded-full bg-(--home-subtle) px-3.5 py-1.5 text-xs font-bold text-(--home-focus)" data-contact-work-status>
                        <span class="size-2 rounded-full bg-current {{ $workStatusColor }}" aria-hidden="true"></span>
                        {{ __($workStatusLabel) }}
                    </p>
                @endif
                <h2 id="contact-title" class="home-heading-shimmer text-[clamp(1.5rem,3vw,2rem)] leading-tight font-bold text-balance">{{ __('Have a big idea? Let’s build it together!') }}</h2>
                <p class="mb-2 text-(--home-muted)">{{ __('Have a question or a project in mind? Send a message.') }}</p>
                <button type="button" class="{{ $primaryButton }}" data-contact-open aria-haspopup="dialog" aria-controls="contact-dialog">
                    {{ __('Start a conversation') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <path fill="currentColor" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10s-4.477 10-10 10H2l2.929-2.929A9.97 9.97 0 0 1 2 12m4.828 8H12a8 8 0 1 0-8-8c0 2.152.851 4.165 2.343 5.657l1.414 1.414zM8 13h8a4 4 0 0 1-8 0" />
                    </svg>
                </button>

                @if(session('contact_success'))<p class="mt-5 rounded-xl border border-emerald-500/30 bg-emerald-100 p-4 font-medium text-emerald-950" role="status">{{ session('contact_success') }}</p>@endif
            </div>
            @if($contactLinks->isNotEmpty())
                <ul class="mt-4 grid gap-4 min-[768px]:grid-cols-2" aria-label="{{ __('Social links') }}" data-above-footer-socials>
                    @foreach($contactLinks as $link)
                        @php
                            $host = strtolower(parse_url($link->url, PHP_URL_HOST) ?: '');
                            $network = $link->icon_key ?: match ($host) {
                                'instagram.com', 'www.instagram.com' => 'instagram',
                                't.me', 'telegram.me', 'www.telegram.me' => 'telegram',
                                default => null,
                            };
                            $account = explode('/', trim(parse_url($link->url, PHP_URL_PATH) ?? '', '/'))[0];
                        @endphp
                        <li>
                            <a @class([$contactLink, 'from-[#ed873c] to-[#c12066]' => $network === 'instagram', 'from-[#28a4db] to-[#087caf]' => $network === 'telegram', 'from-home-accent-800 to-home-contact-gradient-end' => !in_array($network, ['instagram', 'telegram'], true)])
                                href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">
                                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white/20 backdrop-blur-[4px] motion-safe:transition-transform motion-safe:duration-(--home-hover-duration) motion-safe:group-hover/social:transform-[rotate(-5deg)_scale(1.06)]"><x-contact-icon :url="$link->url" :icon="$link->icon_key" /></span>
                                <span class="min-w-0 [overflow-wrap:anywhere]">
                                    <strong class="block text-[13.5px] leading-[1.4] font-bold">{{ $link->publicText('label') }}</strong>
                                    @if(in_array($network, ['telegram', 'instagram'], true) && preg_match('/^[a-zA-Z0-9._]{1,64}$/', $account))
                                        <small class="mt-0.5 block w-fit text-[11.5px] leading-normal font-semibold text-white/90" dir="ltr">{{ '@'.$account }}</small>
                                    @endif
                                </span>
                                <svg class="size-5 drop-shadow-[0_1px_2px_#00000080] motion-safe:transition-transform motion-safe:duration-(--home-hover-duration)
                                    motion-safe:group-hover/social:ltr:transform-[translate(3px,-3px)_scale(1.1)] motion-safe:group-hover/social:rtl:transform-[translate(-3px,-3px)_scale(1.1)]"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path class="rtl:hidden" d="M7 17 17 7m-9 0h9v9" />
                                    <path class="ltr:hidden" d="M17 17 7 7m9 0H7v9" />
                                </svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <x-home-palette />
    <x-home-quick-contact :links="$networkLinks" />

    <dialog id="contact-dialog" class="fixed inset-0 m-auto max-h-[90dvh] w-[calc(100%-32px)] max-w-xl overflow-y-auto rounded-[24px] border border-(--home-line) bg-(--home-surface) p-0 text-(--home-text) shadow-2xl backdrop:bg-home-dark-canvas/75 backdrop:backdrop-blur-sm" aria-labelledby="contact-dialog-title" @if($errors->any() || session('contact_error')) data-auto-open @endif>
        <div class="p-6 sm:p-8">
            <div class="flex items-center justify-between gap-4 [&>h2]:text-xl [&>h2]:font-bold">
                <h2 id="contact-dialog-title">{{ __('Send message') }}</h2>
                <button type="button" class="grid size-10 shrink-0 cursor-pointer place-items-center rounded-full border border-(--home-line) bg-(--home-subtle) text-2xl text-(--home-text) transition-colors duration-(--home-hover-duration) hover:border-(--home-focus)" data-contact-close aria-label="{{ __('Close') }}"><span aria-hidden="true">×</span></button>
            </div>
            <p class="mt-2 text-sm leading-7 text-(--home-muted)">{{ __('Have a question or a project in mind? Send a message.') }}</p>
            @if(session('contact_error'))<p class="mt-5 rounded-xl border border-red-900/20 bg-red-50/70 p-4 font-medium text-red-900" role="alert">{{ session('contact_error') }}</p>@endif
            @if($errors->any())<div class="mt-5 rounded-xl border border-red-900/20 bg-red-50/70 p-4 text-red-900" role="alert"><p>{{ __('Please correct the following:') }}</p><ul class="mt-2 list-disc ps-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ \App\Support\PublicUrl::route('contact.store') }}" class="mt-6 grid gap-4">
                @csrf
                <div class="sr-only" aria-hidden="true"><label for="website">{{ __('Website') }}</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="{{ $contactLabel }}" for="contact-name">{{ __('Name') }}</label><input class="{{ $contactInput }}" id="contact-name" name="name" type="text" maxlength="120" autocomplete="name" value="{{ old('name') }}" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"></div>
                    <div><label class="{{ $contactLabel }}" for="contact-email">{{ __('Email') }}</label><input class="{{ $contactInput }}" id="contact-email" name="email" type="email" maxlength="254" autocomplete="email" value="{{ old('email') }}" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"></div>
                </div>
                <div><label class="{{ $contactLabel }}" for="contact-subject">{{ __('Subject') }}</label><input class="{{ $contactInput }}" id="contact-subject" name="subject" type="text" maxlength="200" value="{{ old('subject') }}" required aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"></div>
                <div><label class="{{ $contactLabel }}" for="contact-message">{{ __('Message') }}</label><textarea class="{{ $contactInput }} min-h-32" id="contact-message" name="message" maxlength="5000" required aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}">{{ old('message') }}</textarea></div>
                <button class="{{ $primaryButton }}" type="submit">{{ __('Send message') }} <span aria-hidden="true">↗</span></button>
            </form>
        </div>
    </dialog>
</x-layouts.public>
