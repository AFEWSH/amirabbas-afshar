@php
    use App\Support\ServiceEstimate;
    $money = fn (?int $amount) => ServiceEstimate::money($amount, $estimate['currency']);
@endphp
@if($estimate)
    @if($estimate['package'])
        <p class="mt-1 font-bold text-(--home-focus)">{{ $estimate['package'] }}</p>
    @endif
    <dl class="mt-4 space-y-3">
        @if($estimate['base'] !== null && count($estimate['items']))
            <div class="flex flex-wrap justify-between gap-x-2 text-sm">
                <dt class="text-(--home-muted)">{{ __('services.base') }}</dt><dd>{{ $money($estimate['base']) }}</dd>
            </div>
        @endif
        <div>
            <dt class="text-sm text-(--home-muted)">{{ __($estimate['requires_review'] ? 'services.known_one_time' : 'services.one_time') }}</dt>
            <dd class="text-xl font-extrabold text-(--home-focus)" data-estimate-amount>
                @if($amount = $money($estimate['one_time']))
                    {{ $estimate['starting'] ? __('services.from_amount', ['amount' => $amount]) : $amount }}
                @else
                    {{ __('services.custom_quote') }}
                @endif
            </dd>
        </div>
        @if($monthly = $money($estimate['monthly']))
            <div class="flex flex-wrap justify-between gap-x-2">
                <dt class="text-sm text-(--home-muted)">{{ __($estimate['requires_review'] ? 'services.known_monthly' : 'services.monthly') }}</dt><dd class="font-bold">{{ $monthly }}</dd>
            </div>
        @endif
        <div class="flex flex-wrap justify-between gap-x-2">
            <dt class="text-sm text-(--home-muted)">{{ __('Implementation duration') }}</dt>
            <dd class="text-sm font-semibold">{{ $estimate['duration'] ?? __('services.review_duration') }}</dd>
        </div>
    </dl>
    @if($estimate['requires_review'])
        <p class="mt-4 rounded-[14px] border border-(--home-line) px-3 py-2 text-sm leading-6 text-(--home-text)">{{ __('services.review') }}</p>
    @endif
    @if($count = count($estimate['items']))
        <details class="mt-4 border-t border-(--home-line) pt-3" data-estimate-details open>
            <summary class="cursor-pointer rounded-sm text-sm font-bold">{{ trans_choice('services.features_count', $count, ['count' => ServiceEstimate::number($count)]) }}</summary>
            <ul class="mt-2 max-h-60 space-y-2 overflow-y-auto pe-1 text-sm">
                @foreach($estimate['items'] as $item)
                    <li class="border-b border-(--home-line) pb-2">
                        <div class="flex flex-wrap justify-between gap-x-2">
                            <span>{{ $item['name'] }} @if($item['quantity'] > 1) × {{ ServiceEstimate::number($item['quantity']) }} @endif</span>
                            <span class="font-semibold">{{ ServiceEstimate::label($item, $estimate['currency']) }}</span>
                        </div>
                        @if($item['included'] > 0 && $item['included'] < $item['quantity'])
                            <p class="text-xs text-(--home-muted)">{{ __('services.included_units', ['count' => ServiceEstimate::number($item['included'])]) }}</p>
                        @endif
                        @if($item['dependencies'])
                            <p class="text-xs text-(--home-muted)">{{ __('services.added_for', ['names' => implode(app()->getLocale() === 'fa' ? '، ' : ', ', array_unique($item['dependencies']))]) }}</p>
                        @elseif($item['required'])
                            <p class="text-xs text-(--home-muted)">{{ __('services.required') }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </details>
    @endif
    <p class="mt-4 text-xs leading-5 text-(--home-muted)">{{ __('services.estimate_note') }}</p>
@endif
