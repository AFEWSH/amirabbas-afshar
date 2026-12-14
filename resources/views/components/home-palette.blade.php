@php
    $presets = [
        ['Violet', 0],
        ['Blue', -45],
        ['Teal', -100],
        ['Green', -145],
        ['Amber', 128],
        ['Rose', 70],
    ];
@endphp

<div data-home-palette hidden>
    <button type="button" popovertarget="home-palette-panel" aria-label="{{ __('Color palette') }}"
        class="fixed bottom-[calc(1rem+var(--home-mobile-nav-clearance)+env(safe-area-inset-bottom))] left-[calc(1rem+env(safe-area-inset-left))] z-40 grid size-12 min-[992px]:size-14 cursor-pointer place-items-center rounded-full border border-(--home-focus) bg-(--home-surface) text-(--home-text) shadow-lg transition-colors duration-(--home-hover-duration) hover:bg-(--home-subtle)">
        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3a9 9 0 1 0 0 18h1.3a1.8 1.8 0 0 0 1.4-2.9 1.8 1.8 0 0 1 1.4-2.9H18a3 3 0 0 0 3-3C21 7 17 3 12 3Z"/>
            <path d="M7.5 12h.01M9 8h.01m4-1h.01m4 2h.01" stroke-width="2.5"/>
        </svg>
    </button>

    <div id="home-palette-panel" popover role="dialog" aria-labelledby="home-palette-title"
        class="fixed inset-auto bottom-[calc(4.5rem+var(--home-mobile-nav-clearance)+env(safe-area-inset-bottom))] left-[calc(1rem+env(safe-area-inset-left))] m-0 max-h-[calc(100dvh-5.5rem-var(--home-mobile-nav-clearance)-env(safe-area-inset-bottom))] w-[min(20rem,calc(100vw-2rem-env(safe-area-inset-left)-env(safe-area-inset-right)))] overflow-y-auto rounded-2xl border border-(--home-line) bg-(--home-surface) p-4 text-(--home-text) shadow-2xl">
        <div class="flex items-center justify-between gap-3">
            <h2 id="home-palette-title" class="font-bold">{{ __('Color palette') }}</h2>
            <button type="button" popovertarget="home-palette-panel" popovertargetaction="hide" aria-label="{{ __('Close') }}"
                class="grid size-10 cursor-pointer place-items-center rounded-full text-xl transition-colors duration-(--home-hover-duration) hover:bg-(--home-subtle)"><span aria-hidden="true">×</span></button>
        </div>

        <div class="mt-2 grid grid-cols-3 gap-2" role="group" aria-label="{{ __('Preset palettes') }}">
            @foreach($presets as [$label, $shift])
                <button type="button" data-palette-shift="{{ $shift }}" aria-pressed="false"
                    class="group grid min-h-14 cursor-pointer justify-items-center gap-1 rounded-xl border border-(--home-line) p-2 text-center text-xs font-medium transition-colors duration-(--home-hover-duration) hover:bg-(--home-subtle) aria-pressed:border-(--home-focus) aria-pressed:bg-(--home-subtle)">
                    <span class="grid size-6 place-items-center rounded-full bg-[oklch(62%_0.18_var(--swatch-hue))] text-white" style="--swatch-hue: {{ 293 + $shift }}" aria-hidden="true">
                        <svg class="invisible size-4 group-aria-pressed:visible" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="m3.5 8 3 3 6-6"/></svg>
                    </span>
                    <span>{{ __($label) }}</span>
                </button>
            @endforeach
        </div>

        <div class="mt-4 border-t border-(--home-line) pt-3">
            <label for="home-palette-hue" class="text-sm font-bold">{{ __('Custom hue') }}</label>
            <input id="home-palette-hue" class="home-palette-range" type="range" dir="ltr" min="-180" max="180" value="0">
            <button type="button" data-palette-reset
                class="min-h-10 cursor-pointer rounded-lg px-2 text-sm text-(--home-muted) transition-colors duration-(--home-hover-duration) hover:bg-(--home-subtle) hover:text-(--home-text)">{{ __('Restore default palette') }}</button>
        </div>
    </div>
</div>
