<tr
    @class(['pg-filter-row', $renderThemeClass('filter-row')])
    x-show="showFilters"
    x-cloak
>
    @foreach ($columns as $column)
        @if ($column->type !== 'actions')
            <td
                @class($renderThemeClass('filter-row.td'))
                wire:key="{{ $columnKey($column) }}-filter"
            >
                {!! $renderFilter($column) !!}
            </td>
        @else
            <td
                @class([
                    'pg-filter-row__actions',
                    $renderThemeClass('filter-row.actions'),
                ])
                wire:key="{{ $columnKey($column) }}-filter"
            >
                {!! $renderTheme('concerns.filtering.toolbar.reset-button') !!}
            </td>
        @endif
    @endforeach
</tr>
