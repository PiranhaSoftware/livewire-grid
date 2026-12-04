<div @class([
    'pg-filters__time-filter',
    $renderThemeClass('filters.time-filter', 'flex gap-2'),
])>
    @if (in_array($operator, ['between', 'from'], true))
        <input
            type="time"
            aria-label="{{ $operator === 'between' ? __('From') : $filter->label }}"
            @class([
                'pg-filters__time-filter__from-input',
                $renderThemeClass(
                    'filters.time-filter.from-input',
                    'bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
            ])
            wire:model.live="{{ $filterValueKey($column, $i) }}.from"
        >
    @endif
    @if (in_array($operator, ['between', 'until'], true))
        <input
            type="time"
            aria-label="{{ $operator === 'between' ? __('To') : $filter->label }}"
            @class([
                'pg-filters__time-filter__to-input',
                $renderThemeClass(
                    'filters.time-filter.to-input',
                    'bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
            ])
            wire:model.live="{{ $filterValueKey($column, $i) }}.to"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
