@php
    use App\Models\Service;
    use App\Support\PublicUrl;
    use App\Support\ServiceEstimate;

    $field = 'mt-1 w-full min-w-0 rounded-xl border border-(--home-line) bg-(--home-canvas) px-3 py-2.5 text-(--home-text) outline-none focus-visible:border-(--home-focus) focus-visible:ring-1 focus-visible:ring-(--home-focus)';
    $control = 'size-5 shrink-0 cursor-pointer accent-(--home-focus) focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-(--home-focus)';
    $card = 'rounded-[20px] border border-(--home-line) bg-(--home-surface) p-4 sm:p-5';
    $hasChoices = $calculator->packages->isNotEmpty() || $calculator->modules->isNotEmpty();
    $groups = $calculator->modules->sortBy(fn ($item) => $item->module->category?->sort_order ?? PHP_INT_MAX)
        ->groupBy(fn ($item) => $item->module->service_module_category_id ?? 0, preserveKeys: true);
    $effective = collect($estimate['items'] ?? [])->keyBy('id');
    $namedErrors = $errors->getBag('service');
    $configurationMessage = $namedErrors->first('configuration') ?: $configurationError;
@endphp

<section id="project-configurator" aria-labelledby="configurator-title" class="scroll-mt-24">
    <h2 id="configurator-title" class="{{ $heading }}">{{ __('services.customize') }}</h2>
    <div class="mt-3 flex flex-wrap items-baseline justify-between gap-3">
        <p class="text-(--home-muted)">{{ __($calculator->online() ? 'services.setup' : 'services.quote_setup') }}</p>
        <a href="#project-estimate" class="text-sm font-bold text-(--home-focus) underline underline-offset-4 lg:hidden">{{ __('services.summary_link') }}</a>
    </div>

    <form method="post" action="{{ PublicUrl::route('services.configure', $service->publicSlug()) }}"
        class="mt-6 grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1.8fr)_minmax(0,1fr)]" data-service-configurator
        data-draft="{{ app()->getLocale() }}:{{ $service->publicSlug() }}" data-fresh="{{ !$configurationMessage && !$namedErrors->any() && !session()->has('service_draft') && !request()->has('package') ? 1 : 0 }}" data-sent="{{ session('service_success') ? 1 : 0 }}"
        data-updating="{{ __('services.updating') }}" data-updated="{{ __('services.updated') }}" data-unavailable="{{ __('services.unavailable') }}">
        @csrf
        <input type="hidden" name="fingerprint" value="{{ $estimate ? ServiceEstimate::fingerprint($estimate) : '' }}">
        <input type="hidden" name="applied_package_id" value="{{ $packageId }}">
        <div class="grid min-w-0 grid-cols-1 gap-5">
            @if($calculator->packages->isNotEmpty())
                <fieldset class="min-w-0" @if($calculator->modules->isNotEmpty()) aria-describedby="package-help" @endif>
                    <legend class="text-lg font-extrabold">{{ __('services.packages') }}</legend>
                    @if($calculator->modules->isNotEmpty())
                        <p id="package-help" class="mt-2 text-sm leading-6 text-(--home-muted)">{{ __('services.package_help') }}</p>
                    @endif
                    <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <label class="{{ $card }} flex cursor-pointer items-start gap-3 has-checked:border-(--home-focus) hover:border-(--home-focus)">
                            <input class="{{ $control }} mt-0.5" type="radio" name="package_id" value="" @checked($packageId === null)>
                            <span class="font-bold">{{ __('services.base_configuration') }}</span>
                        </label>
                        @foreach($calculator->packages as $package)
                            @php
                                $packageAmount = $calculator->online()
                                    ? ServiceEstimate::money($package->resolvedBaseAmount($service->base_amount), $service->currency)
                                    : null;
                                $featureGroups = $package->publicFeatureGroups();
                            @endphp
                            <div class="{{ $card }} has-checked:border-(--home-focus)">
                                <label class="flex cursor-pointer items-start gap-3">
                                    <input class="{{ $control }} mt-0.5" type="radio" name="package_id" value="{{ $package->id }}" @checked($packageId === $package->id)>
                                    <span class="grid min-w-0 gap-1">
                                        <span class="font-bold">{{ $package->publicText('name') }}</span>
                                        @if($package->is_recommended)
                                            <span class="text-xs font-bold text-(--home-focus)">{{ __('services.recommended') }}</span>
                                        @endif
                                        @foreach(['summary', 'value_proposition', 'audience', 'duration'] as $property)
                                            @if($package->publicText($property))
                                                <span class="text-sm leading-5 text-(--home-muted)">{{ $package->publicText($property) }}</span>
                                            @endif
                                        @endforeach
                                        @if($packageAmount !== null)
                                            <span class="text-sm font-semibold text-(--home-focus)">{{ __('services.from_amount', ['amount' => $packageAmount]) }}</span>
                                        @elseif(!$package->inherit_service_price)
                                            <span class="text-sm font-semibold text-(--home-focus)">{{ __('services.custom_quote') }}</span>
                                        @endif
                                    </span>
                                </label>
                                @if($featureGroups !== [])
                                    <details class="mt-3 border-t border-(--home-line) pt-3 text-sm">
                                        <summary class="cursor-pointer font-semibold text-(--home-focus)">{{ __('services.package_features') }}</summary>
                                        @foreach($featureGroups as $group)
                                            <p class="mb-1 mt-3 font-semibold">{{ $group['title'] }}</p>
                                            @if($group['items'] !== [])
                                                <ul class="list-disc space-y-1 ps-5 text-(--home-muted)">
                                                    @foreach($group['items'] as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endforeach
                                    </details>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <noscript><button type="submit" formnovalidate name="intent" value="package" class="{{ $secondary }} mt-3">{{ __('services.apply_package') }}</button></noscript>
                </fieldset>
            @endif

            @if($groups->isNotEmpty())
                <div>
                    <h3 class="text-lg font-extrabold">{{ __('services.modules') }}</h3>
                    @foreach($groups as $group)
                        <fieldset class="mt-4 min-w-0">
                            @if($groups->count() > 1 || $group->first()->module->category?->publicText('name'))
                                <legend class="pb-2 text-sm font-bold text-(--home-muted)">{{ $group->first()->module->category?->publicText('name') ?? __('services.other_features') }}</legend>
                            @endif
                            <div class="grid grid-cols-1 gap-2">
                                @foreach($group as $id => $assignment)
                                    @php
                                        $module = $assignment->module;
                                        $moduleTitle = $module->publicText('name');
                                        $amount = ServiceEstimate::money($calculator->unitAmount($assignment), $service->currency);
                                        $price = match (true) {
                                            $module->pricing_type === 'free' => __('services.types.free'),
                                            $module->pricing_type === 'quote', $amount === null => __('services.custom_quote'),
                                            $module->pricing_type === 'monthly' => __('services.per_month', ['amount' => $amount]),
                                            $module->pricing_type === 'quantity' => __('services.per_unit', ['amount' => $amount]),
                                            $module->pricing_type === 'starting' => __('services.from_amount', ['amount' => $amount]),
                                            default => $amount,
                                        };
                                        $dependencies = $module->dependencies->map(fn ($dependency) => $calculator->modules->firstWhere('service_module_id', $dependency->id)?->module->publicText('name'))->filter();
                                        $forced = $assignment->is_required || $assignment->included_quantity > 0;
                                        $quantity = $module->max_quantity > 1;
                                        $current = $effective->get($id);
                                        $autoSelected = !$forced && (($current['required'] ?? false) || !empty($current['dependencies']));
                                    @endphp
                                    <div class="{{ $card }} has-checked:border-(--home-focus) data-[automatic]:border-(--home-focus)" data-module-row="{{ $id }}" @if($autoSelected) data-automatic @endif>
                                        <div class="flex flex-wrap items-start justify-between gap-3">
                                            <label class="flex min-w-0 flex-1 cursor-pointer items-start gap-3" for="module-{{ $id }}">
                                                <input class="{{ $control }} mt-0.5 disabled:cursor-default" id="module-{{ $id }}" type="checkbox" name="modules[{{ $id }}]" value="1"
                                                    data-module="{{ $id }}" aria-describedby="module-automatic-{{ $id }}" @checked($forced || isset($selection[$id])) @disabled($forced)>
                                                @if($forced && $quantity)
                                                    <input type="hidden" name="modules[{{ $id }}]" value="1">
                                                @endif
                                                <span class="min-w-0 font-bold">
                                                    @if(isset(Service::ICONS[$module->icon]))
                                                        @svg('heroicon-o-'.$module->icon, 'me-1 inline size-5 text-(--home-focus)')
                                                    @endif
                                                    {{ $moduleTitle }}
                                                </span>
                                            </label>
                                            <span class="shrink-0 text-sm font-bold text-(--home-focus)">{{ $assignment->included_quantity === $module->max_quantity ? __('services.included') : $price }}</span>
                                        </div>
                                        <p id="module-automatic-{{ $id }}" data-module-automatic class="ms-8 mt-1 text-xs font-semibold text-(--home-focus)" @if(!$autoSelected) hidden @endif>{{ __('services.automatic') }}</p>
                                        @if($forced || $assignment->is_recommended)
                                            <p class="ms-8 mt-1 text-xs font-semibold text-(--home-focus)">{{ __($forced ? 'services.required' : 'services.recommended') }}</p>
                                        @endif
                                        @if($summary = $module->publicText('summary'))
                                            <p class="ms-8 mt-2 text-sm leading-6 text-(--home-muted)">{{ $summary }}</p>
                                        @endif
                                        @if($dependencies->isNotEmpty())
                                            <p class="ms-8 mt-2 text-xs text-(--home-muted)">{{ __('services.requires', ['names' => $dependencies->join(app()->getLocale() === 'fa' ? '، ' : ', ')]) }}</p>
                                        @endif
                                        @if($description = $module->publicText('description'))
                                            <details class="ms-8 mt-2 text-sm">
                                                <summary class="cursor-pointer rounded-sm text-(--home-focus)">{{ __('services.view_details') }}</summary>
                                                <p class="mt-1 whitespace-pre-line leading-6 text-(--home-muted)">{{ $description }}</p>
                                            </details>
                                        @endif
                                        @if($note = $module->publicText('duration'))
                                            <p class="ms-8 mt-2 text-xs text-(--home-muted)">{{ $note }}</p>
                                        @endif
                                        @if($quantity)
                                            <label class="ms-8 mt-3 flex w-fit flex-wrap items-center gap-2 text-sm font-semibold">
                                                <span>{{ $module->publicText('unit') ? __('services.quantity').' · '.$module->publicText('unit') : __('services.quantity') }} <span class="sr-only">{{ $moduleTitle }}</span></span>
                                                <input class="w-24 rounded-lg border border-(--home-line) bg-(--home-canvas) px-2 py-1.5 focus-visible:outline-(--home-focus)" type="number" dir="ltr"
                                                    name="quantities[{{ $id }}]" min="{{ $module->min_quantity }}" max="{{ $module->max_quantity }}"
                                                    value="{{ $selection[$id] ?? ($forced ? max($module->default_quantity, $assignment->included_quantity ?? 0) : $module->default_quantity) }}" data-quantity="{{ $id }}" data-default="{{ max($module->default_quantity, $assignment->included_quantity ?? 0) }}">
                                            </label>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>
            @endif
            @if($hasChoices)
                <div class="flex flex-wrap gap-2">
                    <button class="{{ $secondary }}" type="submit" name="intent" value="estimate" formnovalidate>{{ __('services.update') }}</button>
                    <button class="{{ $secondary }}" type="submit" name="intent" value="reset" formnovalidate>{{ __('services.reset') }}</button>
                </div>
            @endif
            <p class="sr-only" role="status" data-estimate-status></p>
            <p class="rounded-xl border border-(--home-focus) px-3 py-2 text-sm font-semibold text-(--home-focus)" role="alert" data-estimate-error @if(!$configurationMessage) hidden @endif>{{ $configurationMessage }}</p>
        </div>

        <aside id="project-estimate" aria-labelledby="estimate-title"
            class="scroll-mt-24 rounded-[20px] border border-(--home-line) bg-(--home-surface) p-5 sm:p-6 lg:sticky lg:top-24 lg:col-start-2 lg:row-start-1 lg:row-span-2 lg:max-h-[calc(100dvh-7rem)] lg:overflow-y-auto">
            <h3 id="estimate-title" class="text-lg font-extrabold">{{ __('services.summary') }}</h3>
            <div data-estimate-summary @if(!$estimate) hidden @endif>@include('services.summary', ['estimate' => $estimate])</div>
            <a class="{{ $primary }} mt-4 w-full" href="#inquiry">{{ __('services.inquiry') }}</a>
        </aside>

        <section id="inquiry" aria-labelledby="inquiry-title" class="min-w-0 scroll-mt-24 rounded-[20px] border border-(--home-line) bg-(--home-surface) p-4 sm:p-6">
            <h3 id="inquiry-title" class="text-xl font-extrabold">{{ __('services.inquiry') }}</h3>
            @if(session('service_success'))
                <p class="mt-3 font-semibold text-(--home-focus)" role="status">{{ session('service_success') }}</p>
            @endif
            @if($namedErrors->has('submission'))
                <p class="mt-3 font-semibold text-(--home-focus)" role="alert">{{ $namedErrors->first('submission') }}</p>
            @endif
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach([
                    'name' => ['text', 'name', 120, true],
                    'email' => ['email', 'email', 254, true],
                    'phone' => ['tel', 'tel', 40, false],
                    'business' => ['text', 'organization', 160, false],
                ] as $key => [$type, $autocomplete, $max, $required])
                    <label class="min-w-0 text-sm font-semibold">
                        {{ __('services.'.$key) }}
                        <input class="{{ $field }}" type="{{ $type }}" name="{{ $key }}" id="inquiry-{{ $key }}" autocomplete="{{ $autocomplete }}"
                            value="{{ old($key) }}" maxlength="{{ $max }}" @required($required) @if($type === 'email' || $type === 'tel') dir="ltr" @endif
                            @if($namedErrors->has($key)) aria-invalid="true" aria-describedby="inquiry-error-{{ $key }}" @endif>
                        @if($namedErrors->has($key))
                            <span class="mt-1 block text-(--home-focus)" id="inquiry-error-{{ $key }}">{{ $namedErrors->first($key) }}</span>
                        @endif
                    </label>
                @endforeach
            </div>
            <label class="mt-4 block text-sm font-semibold">
                {{ __('services.message') }}
                <textarea class="{{ $field }}" name="message" rows="4" minlength="10" maxlength="5000" required
                    @if($namedErrors->has('message')) aria-invalid="true" aria-describedby="inquiry-error-message" @endif>{{ old('message') }}</textarea>
                @if($namedErrors->has('message'))
                    <span class="mt-1 block text-(--home-focus)" id="inquiry-error-message">{{ $namedErrors->first('message') }}</span>
                @endif
            </label>
            <div hidden>
                <label>Website<input type="text" name="website" value="" tabindex="-1" autocomplete="off"></label>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="submit" name="intent" value="send" class="{{ $primary }} [&[hidden]]:hidden" @if(!$estimate) hidden @endif>{{ __('services.send') }}</button>
                <button type="submit" name="intent" value="consultation" class="{{ $secondary }} [&[hidden]]:hidden" data-consultation @if($estimate) hidden @endif>{{ __('services.send_consultation') }}</button>
            </div>
        </section>
    </form>
</section>
