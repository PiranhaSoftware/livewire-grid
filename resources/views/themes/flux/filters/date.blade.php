<div @class([
    'pg-filters__date-filter',
    $renderThemeClass('filters.date-filter', 'flex gap-2'),
])>
    {{-- component tags cannot have @if inside them, but a null attribute is left out --}}
    @php
        $weekdays = $constraints['weekdays'] ?? null ? implode(',', $constraints['weekdays']) : null;
        $weekdayCheck = <<<'JS'
        const d = $el.valueAsDate?.getUTCDay();
        $el.setCustomValidity(d !== undefined && $el.dataset.weekdays && ! $el.dataset.weekdays.split(',').includes(String(d || 7)) ? $el.dataset.weekdayMessage : '');
        $el.reportValidity()
        JS;
    @endphp

    @if (in_array($operator, ['between', 'from', 'on'], true))
        <flux:input
            type="date"
            aria-label="{{ $operator === 'between' ? __('From') : $filter->label }}"
            @class([
                'pg-filters__date-filter__from-input',
                $renderThemeClass('filters.date-filter.from-input'),
            ])
            :min="$constraints['min'] ?? null"
            :max="$constraints['max'] ?? null"
            :data-weekdays="$weekdays"
            :data-weekday-message="$weekdays ? __('That day is not available.') : null"
            :x-on:input="$weekdays ? $weekdayCheck : null"
            size="sm"
            wire:model.live="{{ $filterValueKey($column, $i) }}.from"
        />
    @endif
    @if (in_array($operator, ['between', 'until'], true))
        <flux:input
            type="date"
            aria-label="{{ $operator === 'between' ? __('To') : $filter->label }}"
            @class([
                'pg-filters__date-filter__to-input',
                $renderThemeClass('filters.date-filter.to-input'),
            ])
            :min="$constraints['min'] ?? null"
            :max="$constraints['max'] ?? null"
            :data-weekdays="$weekdays"
            :data-weekday-message="$weekdays ? __('That day is not available.') : null"
            :x-on:input="$weekdays ? $weekdayCheck : null"
            size="sm"
            wire:model.live="{{ $filterValueKey($column, $i) }}.to"
        />
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
