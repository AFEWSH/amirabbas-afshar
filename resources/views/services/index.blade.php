<x-layouts.public :title="__('Services')" :description="__('Explore the services I offer, implementation timelines and prices.')">
    <div class="site-container inner-page">
        <header class="listing-hero">
            <div class="listing-hero-copy">
                <a class="listing-back-link" href="{{ \App\Support\PublicUrl::route('home') }}">{{ __('Home') }}</a>
                <h1>{{ __('Services') }}<span>.</span></h1>
                <p>{{ __('Explore the services I offer, implementation timelines and prices.') }}</p>
            </div>
        </header>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($services as $service)
                <x-service-card :service="$service" heading="h2" />
            @empty
                <p class="inner-empty md:col-span-2 lg:col-span-3">{{ __('No services have been published yet.') }}</p>
            @endforelse
        </div>
    </div>
</x-layouts.public>
