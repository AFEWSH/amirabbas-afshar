@php
    use App\Support\PublicUrl;

    $name = $service->publicText('name');
    $canonical = PublicUrl::route('services.show', $service->publicSlug());
    $heading = 'home-heading-shimmer text-[clamp(1.6rem,4vw,2.7rem)] font-extrabold leading-tight text-balance';
    $primary = 'inline-flex min-h-12 cursor-pointer items-center justify-center rounded-full bg-home-highlight px-6 py-3 text-center text-sm font-bold text-home-on-highlight transition-colors duration-(--home-hover-duration) hover:bg-home-accent-300 disabled:cursor-not-allowed disabled:opacity-50';
    $secondary = 'inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full border border-(--home-line) bg-(--home-surface) px-5 py-2 text-center text-sm font-bold transition-colors duration-(--home-hover-duration) hover:border-(--home-focus) hover:text-(--home-focus)';
@endphp

<x-layouts.public :title="$name" :description="$service->publicText('description')"
    :canonical="$canonical" :success-notification="session('service_success')">
    <article class="mx-auto w-[calc(100%-24px)] max-w-[1140px] py-8 [overflow-wrap:anywhere] sm:w-[calc(100%-48px)]">
        <a href="{{ $canonical }}" class="inline-flex items-center gap-2 text-sm font-semibold text-(--home-focus)">
            @svg('heroicon-o-arrow-left', 'size-4 rtl:rotate-180', ['aria-hidden' => 'true'])
            {{ __('services.back_to_service') }}
        </a>
        <h1 class="mt-3 mb-8 text-3xl font-extrabold">{{ $name }}</h1>
        @include('services.configurator')
    </article>
</x-layouts.public>
