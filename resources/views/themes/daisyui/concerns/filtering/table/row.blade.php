<tr
    @class([
        'pg-filter-row',
        $renderThemeClass('filter-row', 'bg-base-200'),
    ])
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
                <div class="flex items-center justify-end">
                    {!! $renderTheme('concerns.filtering.toolbar.reset-button') !!}
                </div>
            </td>
        @endif
    @endforeach
</tr>
