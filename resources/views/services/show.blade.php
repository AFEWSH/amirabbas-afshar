@php
    use App\Models\Service;
    use App\Support\PublicUrl;
    use App\Support\ServiceEstimate;

    $name = $service->publicText('name');
    $canonical = PublicUrl::route('services.show', $service->publicSlug());
    $servicesUrl = PublicUrl::route('services.index');
    $image = $service->image_path && \Illuminate\Support\Facades\Storage::disk('site_assets')->exists($service->image_path)
        ? PublicUrl::route('services.image', $service->publicSlug()) : null;
    $base = $service->online_pricing ? ServiceEstimate::money($service->base_amount, $service->currency) : null;
    $heading = 'home-heading-shimmer text-[clamp(1.6rem,4vw,2.7rem)] font-extrabold leading-tight text-balance';
    $primary = 'inline-flex min-h-12 cursor-pointer items-center justify-center rounded-full bg-home-highlight px-6 py-3 text-center text-sm font-bold text-home-on-highlight transition-colors duration-(--home-hover-duration) hover:bg-home-accent-300 disabled:cursor-not-allowed disabled:opacity-50';
    $secondary = 'inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full border border-(--home-line) bg-(--home-surface) px-5 py-2 text-center text-sm font-bold transition-colors duration-(--home-hover-duration) hover:border-(--home-focus) hover:text-(--home-focus)';
    $includedModules = $calculator->modules->filter(fn ($assignment) => $assignment->included_quantity > 0)
        ->map(function ($assignment) {
            $count = $assignment->included_quantity;

            return [
                'title' => $assignment->module->publicText('name'),
                'text' => $count > 1 ? __('services.included_units', ['count' => ServiceEstimate::number($count)]) : $assignment->module->publicText('summary'),
                'icon' => $assignment->module->icon,
            ];
        })->values()->all();
    $data = [
        '@context' => 'https://schema.org',
        '@graph' => [
            array_filter(['@type' => 'Service', '@id' => $canonical.'#service', 'url' => $canonical, 'name' => $name, 'description' => $service->publicText('description'), 'image' => $image]),
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => PublicUrl::route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => __('Services'), 'item' => $servicesUrl],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $name, 'item' => $canonical],
                ],
            ],
        ],
    ];
@endphp

<x-layouts.public :title="$service->publicText('seo_title') ?? $name"
    :description="$service->publicText('seo_description') ?? $service->publicText('description')"
    :canonical="$canonical" :image="$image" :structured-data="$data" :success-notification="session('service_success')">
    <article class="mx-auto w-[calc(100%-24px)] max-w-[1140px] pb-10 [overflow-wrap:anywhere] sm:w-[calc(100%-48px)]">
        <header class="border-b border-(--home-line) pb-10 pt-5 sm:pb-16 sm:pt-8">
            <nav aria-label="{{ __('services.breadcrumb') }}" class="mb-9 text-sm text-(--home-muted)">
                <ol class="flex flex-wrap items-center gap-x-3 gap-y-1">
                    <li><a href="{{ PublicUrl::route('home') }}" class="hover:text-(--home-focus)">{{ __('Home') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ $servicesUrl }}" class="hover:text-(--home-focus)">{{ __('Services') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-semibold text-(--home-text)">{{ $name }}</li>
                </ol>
            </nav>
            <div class="grid grid-cols-1 items-center gap-8 {{ $image ? 'md:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)]' : '' }}">
                <div class="{{ $image ? 'min-w-0' : 'max-w-3xl' }}">
                    @if(isset(Service::ICONS[$service->icon]))
                        <span class="mb-5 inline-grid size-12 place-items-center rounded-[14px] border border-(--home-line) bg-(--home-surface) text-(--home-focus)" aria-hidden="true">
                            @svg('heroicon-o-'.$service->icon, 'size-6')
                        </span>
                    @endif
                    <h1 class="home-heading-shimmer text-[clamp(2.35rem,6vw,4.5rem)] font-extrabold leading-[1.14] text-balance">{{ $name }}</h1>
                    @if($subtitle = $service->publicText('subtitle'))
                        <p class="mt-4 text-xl font-bold">{{ $subtitle }}</p>
                    @endif
                    <p class="mt-4 max-w-2xl whitespace-pre-line text-base leading-7 text-(--home-muted) sm:text-lg">{{ $service->publicText('description') }}</p>
                    @if($value = $service->publicText('value_proposition'))
                        <p class="mt-4 font-semibold text-(--home-focus)">{{ $value }}</p>
                    @endif
                    <dl class="mt-6 flex flex-wrap gap-x-8 gap-y-3">
                        <div>
                            <dt class="text-sm text-(--home-muted)">{{ __('Price') }}</dt>
                            <dd class="font-bold text-(--home-focus)">{{ $base === null ? ($service->publicText('price') ?? __('services.custom_quote')) : __('services.from_amount', ['amount' => $base]) }}</dd>
                        </div>
                        @if($duration = $service->publicText('duration'))
                            <div>
                                <dt class="text-sm text-(--home-muted)">{{ __('Implementation duration') }}</dt>
                                <dd class="font-bold">{{ $duration }}</dd>
                            </div>
                        @endif
                    </dl>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a class="{{ $primary }}" href="#project-configurator">{{ __('services.customize') }}</a>
                        <a class="{{ $secondary }}" href="#inquiry">{{ __('services.consultation') }}</a>
                    </div>
                </div>
                @if($image)
                    <img src="{{ $image }}" alt="{{ $service->publicText('image_alt') ?? $name }}" width="800" height="500"
                        class="aspect-[8/5] w-full rounded-[24px] border border-(--home-line) bg-(--home-surface) object-cover">
                @endif
            </div>
        </header>

        <div class="grid grid-cols-1 gap-12 py-10 sm:gap-16 sm:py-14">
            @if($overview = $service->publicText('overview'))
                <section aria-labelledby="service-overview">
                    <h2 id="service-overview" class="{{ $heading }}">{{ __('services.overview') }}</h2>
                    <p class="mt-5 max-w-3xl whitespace-pre-line leading-8 text-(--home-muted)">{{ $overview }}</p>
                </section>
            @endif

            @foreach(['benefits', 'included'] as $key)
                @if($rows = array_merge($service->section($key), $key === 'included' ? $includedModules : []))
                    <x-service-section :id="'service-'.$key" :title="__('services.'.($key === 'included' ? 'included_features' : $key))" :rows="$rows" :heading="$heading" :mode="$key" />
                @endif
            @endforeach

            @include('services.configurator')

            @foreach(['deliverables', 'process'] as $key)
                @if($rows = $service->section($key))
                    <x-service-section :id="'service-'.$key" :title="__('services.'.$key)" :rows="$rows" :heading="$heading" :mode="$key" />
                @endif
            @endforeach

            @if($service->technologies->isNotEmpty())
                <section aria-labelledby="service-technologies">
                    <h2 id="service-technologies" class="{{ $heading }}">{{ __('services.technologies') }}</h2>
                    <ul class="mt-5 flex flex-wrap gap-2">
                        @foreach($service->technologies as $technology)
                            <li class="rounded-full border border-(--home-line) bg-(--home-surface) px-4 py-2 text-sm font-semibold">{{ $technology->publicText('name') }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if($service->projects->isNotEmpty())
                <section aria-labelledby="service-projects">
                    <h2 id="service-projects" class="{{ $heading }}">{{ __('services.projects') }}</h2>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($service->projects as $project)
                            <x-project-card :project="$project" />
                        @endforeach
                    </div>
                </section>
            @endif

            @if($rows = $service->section('terms'))
                <x-service-section id="service-terms" :title="__('services.terms')" :rows="$rows" :heading="$heading" mode="terms" />
            @endif

            @if($service->faqs->isNotEmpty())
                <section aria-labelledby="service-faq">
                    <h2 id="service-faq" class="{{ $heading }}">{{ __('FAQ') }}</h2>
                    <x-faq-list :faqs="$service->faqs" variant="home" />
                </section>
            @endif

            @if($service->relatedServices->isNotEmpty())
                <section aria-labelledby="service-related">
                    <h2 id="service-related" class="{{ $heading }}">{{ __('services.related') }}</h2>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($service->relatedServices as $related)
                            <x-service-card :service="$related" />
                        @endforeach
                    </div>
                </section>
            @endif

            <section aria-labelledby="service-contact" class="flex flex-wrap items-center justify-between gap-5 rounded-[24px] border border-(--home-line) bg-(--home-surface) p-6 sm:p-8">
                <h2 id="service-contact" class="{{ $heading }}">{{ __('services.start') }}</h2>
                <a class="{{ $primary }}" href="#inquiry">{{ __('services.inquiry') }}</a>
            </section>
        </div>
    </article>
</x-layouts.public>
