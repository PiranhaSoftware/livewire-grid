<div @class([
    'pg-filters__number-filter',
    $renderThemeClass('filters.number-filter', 'd-flex gap-3'),
])>
    @if (in_array($operator, ['between', 'min'], true))
        <input
            type="number"
            @class([
                'pg-filters__number-filter__min-input',
                $renderThemeClass(
                    'filters.number-filter.min-input',
                    'form-control form-control-sm'),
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
                    'form-control form-control-sm'),
            ])
            step="any"
            wire:model.live="{{ $filterValueKey($column, $i) }}.max"
            placeholder="{{ $operator === 'between' ? __('Max') : $filter->label }}"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
