<div @class([
    'pg-filters__date-filter',
    $renderThemeClass('filters.date-filter', 'flex gap-2'),
])>
    @if (in_array($operator, ['between', 'from', 'on'], true))
        <input
            type="date"
            aria-label="{{ $operator === 'between' ? __('From') : $filter->label }}"
            @if ($constraints['min'] ?? null) min="{{ $constraints['min'] }}" @endif
            @if ($constraints['max'] ?? null) max="{{ $constraints['max'] }}" @endif
            @if ($constraints['weekdays'] ?? null) data-weekdays="{{ implode(',', $constraints['weekdays']) }}" x-on:input="const d = $el.valueAsDate?.getUTCDay(); $el.setCustomValidity(d !== undefined && ! $el.dataset.weekdays.split(',').includes(String(d || 7)) ? @js(__('That day is not available.')) : ''); $el.reportValidity()" @endif
            @class([
                'pg-filters__date-filter__from-input',
                $renderThemeClass(
                    'filters.date-filter.from-input',
                    'bg-neutral-secondary-medium min-w-20 border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-2.5 py-2 text-sm'),
            ])
            wire:model.live="{{ $filterValueKey($column, $i) }}.from"
        >
    @endif
    @if (in_array($operator, ['between', 'until'], true))
        <input
            type="date"
            aria-label="{{ $operator === 'between' ? __('To') : $filter->label }}"
            @if ($constraints['min'] ?? null) min="{{ $constraints['min'] }}" @endif
            @if ($constraints['max'] ?? null) max="{{ $constraints['max'] }}" @endif
            @if ($constraints['weekdays'] ?? null) data-weekdays="{{ implode(',', $constraints['weekdays']) }}" x-on:input="const d = $el.valueAsDate?.getUTCDay(); $el.setCustomValidity(d !== undefined && ! $el.dataset.weekdays.split(',').includes(String(d || 7)) ? @js(__('That day is not available.')) : ''); $el.reportValidity()" @endif
            @class([
                'pg-filters__date-filter__to-input',
                $renderThemeClass(
                    'filters.date-filter.to-input',
                    'bg-neutral-secondary-medium min-w-20 border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body block h-10 w-full border px-2.5 py-2 text-sm'),
            ])
            wire:model.live="{{ $filterValueKey($column, $i) }}.to"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
