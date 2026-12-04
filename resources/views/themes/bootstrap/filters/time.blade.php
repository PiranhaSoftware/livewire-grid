<div @class([
    'pg-filters__time-filter',
    $renderThemeClass('filters.time-filter', 'd-flex gap-3'),
])>
    @if (in_array($operator, ['between', 'from'], true))
        <input
            type="time"
            aria-label="{{ $operator === 'between' ? __('From') : $filter->label }}"
            @class([
                'pg-filters__time-filter__from-input',
                $renderThemeClass(
                    'filters.time-filter.from-input',
                    'form-control form-control-sm'),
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
                    'form-control form-control-sm'),
            ])
            wire:model.live="{{ $filterValueKey($column, $i) }}.to"
        >
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
