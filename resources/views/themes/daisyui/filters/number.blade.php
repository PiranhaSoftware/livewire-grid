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
                    'input input-bordered input-sm w-full max-w-xs'),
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
                    'input input-bordered input-sm w-full max-w-xs'),
            ])
            step="any"
            wire:model.live="{{ $filterValueKey($column, $i) }}.max"
            placeholder="{{ $operator === 'between' ? __('Max') : $filter->label }}"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
