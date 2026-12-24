@props(['package', 'service', 'calculator'])

@php
    use App\Support\PublicUrl;
    use App\Support\ServiceEstimate;

    $name = $package->publicText('name');
    $description = $package->publicText('value_proposition') ?? $package->publicText('summary');
    $duration = $package->publicText('duration');
    $amount = $calculator->online()
        ? ServiceEstimate::money($package->resolvedBaseAmount($service->base_amount), $service->currency)
        : null;
    $groups = $package->publicFeatureGroups();

    if ($groups === []) {
        $modules = $calculator->modules->only($package->items->pluck('service_module_assignment_id')->all());
        if ($modules->isNotEmpty()) {
            $groups = [['title' => null, 'items' => $modules->map(fn ($assignment) => $assignment->module->publicText('name'))->all()]];
        }
    }
@endphp

<article class="service-package" @if($package->is_recommended) data-recommended @endif aria-labelledby="package-{{ $package->id }}">
    <div class="service-package-banner">
        @if($package->is_recommended)
            @svg('heroicon-s-sparkles', 'size-3', ['aria-hidden' => 'true'])
            {{ __('services.recommended') }}
        @endif
    </div>

    <header class="service-package-header">
        <h2 id="package-{{ $package->id }}" class="text-lg leading-tight font-bold">{{ $name }}</h2>
        @if($description)
            <p class="mt-2 text-sm leading-snug">{{ $description }}</p>
        @endif
        @if($duration)
            <p class="mt-1 text-xs leading-snug text-(--package-muted)">{{ $duration }}</p>
        @endif
        <p class="service-package-price">{{ $amount === null ? __('services.custom_quote') : __('services.from_amount', ['amount' => $amount]) }}</p>
    </header>

    <a class="service-package-action" href="{{ PublicUrl::route('services.configuration', ['slug' => $service->publicSlug(), 'package' => $package->id]) }}">
        {{ __('services.select_package', ['name' => $name]) }}
        @svg('heroicon-o-arrow-right', 'size-3.5 shrink-0 rtl:rotate-180', ['aria-hidden' => 'true'])
    </a>

    @if($groups !== [])
        <div class="service-package-features">
            @foreach($groups as $group)
                @if($group['title'] && $group['items'] !== [])
                    <h3 class="service-package-feature-heading">{{ $group['title'] }}</h3>
                @endif
                <ul role="list">
                    @foreach($group['items'] ?: [$group['title']] as $item)
                        <li>
                            @svg('heroicon-o-check', 'size-3.5 shrink-0', ['aria-hidden' => 'true'])
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    @endif
</article>
