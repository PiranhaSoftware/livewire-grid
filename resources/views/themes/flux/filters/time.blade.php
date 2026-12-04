<div @class([
    'pg-filters__time-filter',
    $renderThemeClass('filters.time-filter', 'flex gap-2'),
])>
    @if (in_array($operator, ['between', 'from'], true))
        <flux:input
            type="time"
            aria-label="{{ $operator === 'between' ? __('From') : $filter->label }}"
            @class([
                'pg-filters__time-filter__from-input',
                $renderThemeClass('filters.time-filter.from-input'),
            ])
            size="sm"
            wire:model.live="{{ $filterValueKey($column, $i) }}.from"
        />
    @endif
    @if (in_array($operator, ['between', 'until'], true))
        <flux:input
            type="time"
            aria-label="{{ $operator === 'between' ? __('To') : $filter->label }}"
            @class([
                'pg-filters__time-filter__to-input',
                $renderThemeClass('filters.time-filter.to-input'),
            ])
            size="sm"
            wire:model.live="{{ $filterValueKey($column, $i) }}.to"
        />
    @endif
</div>

{{ $renderFilterErrors($column, $i) }}
