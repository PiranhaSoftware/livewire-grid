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
                    'bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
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
                    'bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
            ])
            wire:model.live="{{ $filterValueKey($column, $i) }}.to"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
