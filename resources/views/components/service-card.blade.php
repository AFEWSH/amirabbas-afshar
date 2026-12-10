@props(['service'])
<article id="service-{{ $service->id }}" class="rounded-2xl border border-line bg-surface p-6 sm:p-7">
    <h3 class="text-xl font-semibold text-paper">{{ $service->publicText('name') }}</h3>
    <p class="mt-3 whitespace-pre-line break-words leading-7 text-muted">{{ $service->publicText('description') }}</p>
    <dl class="mt-6 space-y-4 border-t border-line pt-5">
        <div><dt class="text-sm text-muted">{{ __('Implementation duration') }}</dt><dd class="mt-1 break-words font-medium text-paper">{{ $service->publicText('duration') }}</dd></div>
        <div><dt class="text-sm text-muted">{{ __('Price') }}</dt><dd class="mt-1 break-words font-semibold text-accent">{{ $service->publicText('price') }}</dd></div>
    </dl>
</article>
