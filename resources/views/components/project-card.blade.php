@props(['project', 'variant' => 'default'])
@php
    $featured = $variant === 'featured';
    $images = $project->images->take($featured ? 2 : 1);
@endphp

<article @class([
    'relative overflow-hidden border',
    'rounded-2xl border-line bg-surface transition hover:border-accent/60' => ! $featured,
    'group/card flex min-w-0 flex-col rounded-[clamp(1.5rem,4vw,2.5rem)] border-home-accent-200 bg-white p-5 text-home-on-highlight shadow-[0_10px_30px_#0000001a]
     group-data-[stack]/grid:sticky group-data-[stack]/grid:top-[109px] focus-within:z-10 focus-within:ring-2 focus-within:ring-home-accent-700
     focus-within:ring-offset-2 sm:p-[30px] [overflow-wrap:anywhere]' => $featured,
])>
    @if($featured && $images->isNotEmpty())
        <div class="order-last mt-5 grid gap-3 sm:gap-4 {{ $images->count() > 1 ? 'sm:grid-cols-2' : '' }}">
            @foreach($images as $image)
                <img class="h-[clamp(12.5rem,26vw,20rem)] w-full rounded-[18px] bg-home-accent-50 object-cover" src="{{ route('project-images.show', $image) }}"
                    alt="{{ $image->publicText('alt_text') ?: $project->publicText('title') }}" width="1200" height="675" loading="lazy" decoding="async">
            @endforeach
        </div>
    @elseif(! $featured && $images->isNotEmpty())
        <img class="aspect-video w-full object-cover" src="{{ route('project-images.show', $images->first()) }}"
            alt="{{ $images->first()->publicText('alt_text') ?: $project->publicText('title') }}" width="1200" height="675" loading="lazy" decoding="async">
    @endif
    <div class="{{ $featured ? 'grid grid-cols-[minmax(0,1fr)_auto] items-start gap-x-3 sm:block sm:pe-44' : 'p-6 sm:p-7' }}">
        <div>
            @if($project->category?->publicText('name'))
                <p class="{{ $featured ? 'text-sm font-bold text-home-accent-800' : 'text-xs font-semibold uppercase tracking-[.16em] text-accent' }}">{{ $project->category->publicText('name') }}</p>
            @endif
            <h3 class="{{ $featured ? 'text-[clamp(1.5rem,3vw,1.8rem)] leading-tight font-extrabold' : 'mt-3 text-xl font-semibold text-paper' }}">
                <a class="{{ $featured ? 'after:absolute after:inset-0 transition-colors duration-(--home-hover-duration) hover:text-home-accent-800 focus-visible:outline-home-accent-700' : 'after:absolute after:inset-0' }}"
                    href="{{ \App\Support\PublicUrl::route('projects.show', $project->slug) }}">{{ $project->publicText('title') }}</a>
            </h3>
        </div>
        @if($featured)
            <span aria-hidden="true" class="pointer-events-none inline-flex min-h-10 items-center justify-center rounded-full bg-home-accent-100 px-3 py-2 text-center text-xs font-bold text-home-accent-900 transition-colors duration-(--home-hover-duration)
                group-hover/card:bg-home-accent-200 sm:absolute sm:end-[30px] sm:top-[30px] sm:px-5 sm:text-sm">{{ __('View project') }}</span>
        @endif
        <p class="{{ $featured ? 'col-span-full mt-2 text-sm leading-6 text-slate-700 sm:max-w-3xl' : 'mt-3 leading-7 text-muted' }}">{{ $project->publicText('summary') }}</p>
        @if($project->technologies->contains(fn ($technology) => $technology->publicText('name')))
            <p class="{{ $featured ? 'col-span-full mt-2 text-sm text-slate-700' : 'mt-5 text-sm text-muted' }}">{{ $project->technologies->map(fn ($technology) => $technology->publicText('name'))->filter()->join(' · ') }}</p>
        @endif
        @if(! $featured)
            <span aria-hidden="true" class="mt-6 inline-block text-sm font-medium text-accent">{{ __('View project') }}</span>
        @endif
    </div>
</article>
