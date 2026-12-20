@props(['service', 'heading' => 'h3'])
@php
    $price = $service->online_pricing ? \App\Support\ServiceEstimate::money($service->base_amount, $service->currency) : null;
    $price = $price === null ? $service->publicText('price') : __('services.from_amount', ['amount' => $price]);
    $duration = $service->publicText('duration');
@endphp
<article id="service-{{ $service->id }}" class="min-w-0 rounded-[20px] border border-(--home-line) bg-(--home-surface) p-6 [overflow-wrap:anywhere] sm:p-7">
    <{{ $heading }} class="text-xl font-bold">
        <a class="rounded-sm hover:text-(--home-focus)" href="{{ \App\Support\PublicUrl::route('services.show', $service->publicSlug()) }}">{{ $service->publicText('name') }}</a>
    </{{ $heading }}>
    <p class="mt-3 whitespace-pre-line leading-7 text-(--home-muted)">{{ $service->publicText('description') }}</p>
    @if($price !== null || $duration !== null)
        <dl class="mt-6 flex flex-wrap gap-x-6 gap-y-3 border-t border-(--home-line) pt-4">
            @if($duration !== null)
                <div><dt class="text-sm text-(--home-muted)">{{ __('Implementation duration') }}</dt><dd class="font-medium">{{ $duration }}</dd></div>
            @endif
            @if($price !== null)
                <div><dt class="text-sm text-(--home-muted)">{{ __('Price') }}</dt><dd class="font-semibold text-(--home-focus)">{{ $price }}</dd></div>
            @endif
        </dl>
    @endif
</article>
