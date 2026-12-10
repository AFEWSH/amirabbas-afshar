@props(['faqs', 'openFirst' => false, 'variant' => 'default'])
@php($isHome = $variant === 'home')

<div class="{{ $isHome ? 'my-6 grid gap-3' : 'faq-list' }}">
    @forelse($faqs as $faq)
        @if($isHome)
            <details class="group/faq rounded-[20px] border border-(--home-line) bg-(--home-surface) p-6 shadow-[0_4px_15px_#00000005] [overflow-wrap:anywhere]
                [&[open]:not([data-closing])]:border-(--home-focus)"
                data-faq-item data-home-faq-item name="home-faq" @if($openFirst && $loop->first) open @endif>
                <summary class="flex min-h-6 cursor-pointer list-none items-center justify-between gap-4 rounded-sm text-start text-[1.0625rem] leading-[1.4] font-bold
                    [&::-webkit-details-marker]:hidden">
                    <span class="flex min-w-0 items-center">
                        <span class="me-6 w-6 shrink-0 overflow-hidden text-base leading-6 font-bold tabular-nums text-(--home-focus)
                            motion-safe:transition-[width,margin-inline-end,opacity] motion-safe:duration-300 motion-safe:ease-[ease]
                            group-[:is([open]):not([data-closing])]/faq:me-0 group-[:is([open]):not([data-closing])]/faq:w-0 group-[:is([open]):not([data-closing])]/faq:opacity-0"
                            aria-hidden="true"><span class="block w-6 text-center" dir="ltr">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></span>
                        <span class="min-w-0">{{ $faq->publicText('question') }}</span>
                    </span>
                    <svg class="size-5 shrink-0 text-(--home-text)"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path class="origin-center motion-safe:transition-[transform,opacity] motion-safe:duration-300 motion-safe:ease-[ease]
                            group-[:is([open]):not([data-closing])]/faq:transform-[rotate(90deg)_scaleY(0)] group-[:is([open]):not([data-closing])]/faq:opacity-0" d="M12 5v14" />
                    </svg>
                </summary>
                <div class="overflow-clip" data-home-faq-answer>
                    <div class="pt-4">
                        <p class="border-t border-(--home-line) pt-4 leading-[1.45] whitespace-pre-line text-(--home-focus)">{{ $faq->publicText('answer') }}</p>
                    </div>
                </div>
            </details>
        @else
            <details class="faq-item" data-faq-item @if($openFirst && $loop->first) open @endif>
                <summary>{{ $faq->publicText('question') }}</summary>
                <div class="faq-answer">{{ $faq->publicText('answer') }}</div>
            </details>
        @endif
    @empty
        <p class="{{ $isHome ? 'rounded-[20px] border border-dashed border-(--home-line) bg-(--home-surface) p-6 text-center text-(--home-muted)' : 'inner-empty' }}">{{ __('No frequently asked questions have been published yet.') }}</p>
    @endforelse
</div>
