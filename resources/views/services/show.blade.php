@php
    use App\Support\PublicUrl;

    $demoLinks = array_filter([
        'services.view_demo' => $service->demo_url,
        'services.view_admin_demo' => $service->admin_demo_url,
    ], fn (?string $url) => preg_match('/^https?:\/\//i', $url ?? ''));

    $name = $service->publicText('name');
    $canonical = PublicUrl::route('services.show', $service->publicSlug());
    $servicesUrl = PublicUrl::route('services.index');
    $image = $service->image_path && \Illuminate\Support\Facades\Storage::disk('site_assets')->exists($service->image_path)
        ? PublicUrl::route('services.image', $service->publicSlug()) : null;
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
    :canonical="$canonical" :image="$image" :structured-data="$data">
    <div class="mx-auto w-[calc(100%-24px)] min-[576px]:max-w-[516px] min-[768px]:max-w-[696px] min-[992px]:max-w-[936px] min-[1200px]:max-w-[1116px] min-[1400px]:max-w-[1296px]">
        <header class="text-center mt-10">
            <h1 class="home-heading-shimmer text-[clamp(2rem,4.6vw,3.75rem)] font-extrabold leading-[1.14] text-balance">{{ $name }}</h1>
            <p class="mt-4 whitespace-pre-line text-sm leading-7 text-(--home-muted) sm:text-base">{{ $service->publicText('subtitle') }}</p>
            <p class="mt-4 whitespace-pre-line text-sm leading-7 text-(--home-muted) sm:text-base">{{ $service->publicText('description') }}</p>
            <dl class="mt-3 flex flex-wrap items-baseline justify-center gap-x-2 gap-y-1 text-sm">
                <dt class="text-(--home-muted)">{{ __('Implementation duration') }}</dt>
                <dd class="font-semibold">{{ $service->publicText('duration') ?? __('services.review_duration') }}</dd>
            </dl>

            @if($demoLinks !== [])
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    @foreach($demoLinks as $label => $url)
                        <a
                           class="mt-5 home-about-action home-about-action-secondary"
                           href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                            {{ __($label) }}
                            <span class="home-about-action-icon" aria-hidden="true">
                                @svg('heroicon-o-arrow-top-right-on-square')
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </header>



        @if($calculator->packages->isNotEmpty())
            <section class="service-package-grid mt-5" aria-label="{{ __('services.packages') }}" style="--service-package-count: {{ $calculator->packages->count() }}">
                @foreach($calculator->packages as $package)
                    <x-service-package-card :package="$package" :service="$service" :calculator="$calculator" />
                @endforeach
            </section>
        @endif

        @if($calculator->modules->isNotEmpty())
            <section class="mt-10 sm:mt-12" aria-labelledby="service-modules-heading">
                <h2 id="service-modules-heading" class="home-heading-shimmer text-center text-2xl font-extrabold sm:text-3xl">
                    {{ __('services.service_modules') }}
                </h2>
                <p class="mt-4 whitespace-pre-line text-sm leading-7 text-(--home-muted) sm:text-base text-center">{{ __('Optional modules allow you to add new features to your store tailored to your business needs—whether at the time of your initial website purchase or at any other time. The choice and acquisition of these modules are entirely up to you.') }}</p>
                <div class="mt-5 grid gap-4 min-[576px]:grid-cols-2 min-[992px]:grid-cols-3">
                    @foreach($calculator->modules as $assignment)
                        <x-service-module-card :assignment="$assignment" :price="$calculator->modulePriceLabel($assignment)" />
                    @endforeach
                </div>
            </section>
        @endif

        <div class="flex justify-center">
        <a class="mt-5 home-about-action home-about-action-primary"
           href="/purchase-and-support-terms" target="_blank" rel="noopener noreferrer">
            {{ __('Software Purchase, Delivery, and Support Terms') }}
            <span class="home-about-action-icon" aria-hidden="true">
                    @svg('heroicon-c-document-text')
                            </span>
        </a>
        </div>
        <x-featured-projects :projects="$projects" :heading="__('Portfolio')" class="mt-12 sm:mt-16" />
    </div>
</x-layouts.public>
