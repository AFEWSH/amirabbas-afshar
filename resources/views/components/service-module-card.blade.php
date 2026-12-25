@props(['assignment', 'price'])

@php
    $module = $assignment->module;
    $icon = isset(\App\Models\Service::ICONS[$module->icon]) ? $module->icon : 'cube';
    $summary = $module->publicText('summary');
@endphp

<article class="flex min-w-0 flex-col rounded-2xl border border-(--home-line) bg-linear-to-br from-(--home-surface) to-(--home-canvas) p-5 motion-safe:transition-colors hover:border-(--home-focus) [overflow-wrap:anywhere]">
    <div class="flex items-center gap-3">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-(--home-subtle) text-(--home-focus)">
            @svg('heroicon-o-'.$icon, 'size-5', ['aria-hidden' => 'true'])
        </span>
        <h3 class="min-w-0 text-base font-bold leading-snug">{{ $module->publicText('name') }}</h3>
    </div>

    @if($summary)
        <p class="mt-3 text-sm leading-6 text-(--home-muted)">{{ $summary }}</p>
    @endif

    <div class="mt-auto pt-4">
        <p class="border-t border-(--home-line) pt-3 text-base font-extrabold text-(--home-focus)">{{ $price }}</p>
        @if($assignment->included_quantity > 0 && $assignment->included_quantity < $module->max_quantity)
            <p class="mt-1 text-xs text-(--home-muted)">{{ __('services.included_units', ['count' => $assignment->included_quantity]) }}</p>
        @endif
    </div>
</article>
