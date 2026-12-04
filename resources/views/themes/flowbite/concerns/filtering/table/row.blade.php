<tr
    @class([
        'pg-filter-row',
        $renderThemeClass('filter-row', 'bg-neutral-tertiary'),
    ])
    x-show="showFilters"
    x-cloak
>
    @foreach ($columns as $column)
        @if ($column->type !== 'actions')
            <td
                @class($renderThemeClass('filter-row.td', 'px-6 py-2'))
                wire:key="{{ $columnKey($column) }}-filter"
            >
                {!! $renderFilter($column) !!}
            </td>
        @else
            <td
                @class([
                    'pg-filter-row__actions',
                    $renderThemeClass('filter-row.actions', 'px-6 py-2'),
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
