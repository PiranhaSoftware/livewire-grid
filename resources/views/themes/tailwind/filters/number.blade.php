<div @class([
    'pg-filters__number-filter',
    $renderThemeClass('filters.number-filter', 'flex gap-2'),
])>
    @if (in_array($operator, ['between', 'min'], true))
        <input
            type="number"
            @class([
                'pg-filters__number-filter__min-input',
                $renderThemeClass(
                    'filters.number-filter.min-input',
                    'bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block h-9 w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
            ])
            step="any"
            wire:model.live="{{ $filterValueKey($column, $i) }}.min"
            placeholder="{{ $operator === 'between' ? __('Min') : $filter->label }}"
        >
    @endif
    @if (in_array($operator, ['between', 'max'], true))
        <input
            type="number"
            @class([
                'pg-filters__number-filter__max-input',
                $renderThemeClass(
                    'filters.number-filter.max-input',
                    'bg-grid-100 border-grid-300 focus:ring-grid-primary focus:border-grid-primary placeholder:text-grid-content/50 block w-full max-w-xs rounded border px-2.5 py-1.5 text-sm focus:outline-none'),
            ])
            step="any"
            wire:model.live="{{ $filterValueKey($column, $i) }}.max"
            placeholder="{{ $operator === 'between' ? __('Max') : $filter->label }}"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
