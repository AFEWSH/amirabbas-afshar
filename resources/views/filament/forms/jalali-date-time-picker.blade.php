<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        class="admin-jalali-picker"
        lang="fa"
        dir="rtl"
        x-data="adminJalaliPicker($wire.{{ $applyStateBindingModifiers('$entangle(\'' . $getStatePath() . '\')') }}, @js($hasTime()))"
        x-on:focus-input.stop="$refs.trigger.focus()"
        x-on:keydown.escape="if (open) { $event.stopPropagation(); close(true) }"
    >
        <x-filament::input.wrapper :valid="! $errors->has($getStatePath())" :disabled="$isDisabled()">
            <button type="button" class="admin-jalali-trigger" id="{{ $getId() }}"
                aria-controls="{{ $getId() }}-calendar" aria-describedby="{{ $getId() }}-value"
                x-bind:aria-expanded="open"
                x-ref="trigger" x-on:click="toggle()" @disabled($isDisabled() || $isReadOnly())>
                <span id="{{ $getId() }}-value" x-text="displayDate">انتخاب تاریخ شمسی</span>
                <x-filament::icon icon="heroicon-o-calendar-days" class="fi-size-sm" />
            </button>
        </x-filament::input.wrapper>

        <div id="{{ $getId() }}-calendar" class="admin-jalali-calendar" x-show="open" x-cloak>
            <div class="admin-jalali-navigation">
                <button type="button" aria-label="سال قبل" x-on:click="move(-12)">»</button>
                <button type="button" aria-label="ماه قبل" x-on:click="move(-1)">›</button>
                <strong aria-live="polite" x-text="heading"></strong>
                <button type="button" aria-label="ماه بعد" x-on:click="move(1)">‹</button>
                <button type="button" aria-label="سال بعد" x-on:click="move(12)">«</button>
            </div>

            <div class="admin-jalali-days" role="group" aria-label="روزهای ماه">
                @foreach (['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'] as $weekday)
                    <abbr title="{{ $weekday }}">{{ mb_substr($weekday, 0, 1) }}</abbr>
                @endforeach
                <template x-for="day in days" :key="day.value">
                    <button type="button" x-text="day.label" x-bind:aria-label="day.fullDate"
                        x-bind:aria-pressed="day.value === selectedDate" x-bind:aria-current="day.value === today ? 'date' : null"
                        x-bind:class="{ 'outside-month': !day.inMonth }" x-on:click="select(day.value)"></button>
                </template>
            </div>

            <div class="admin-jalali-footer">
                <button type="button" x-on:click="select(today)">امروز</button>
                @unless ($isRequired())
                    <button type="button" x-on:click="state = null; close(true)">پاک کردن</button>
                @endunless
                <button type="button" x-on:click="close(true)">بستن</button>
            </div>
        </div>

        @if ($hasTime())
            <label class="admin-jalali-time" x-show="selectedDate" x-cloak>
                <span>ساعت تهران</span>
                <input type="time" step="1" dir="ltr" required x-bind:value="selectedTime"
                    x-on:change="setTime($event.target)" @disabled($isDisabled() || $isReadOnly())>
            </label>
        @endif
    </div>
</x-dynamic-component>
