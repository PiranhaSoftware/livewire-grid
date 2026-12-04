<flux:table.row
    @class([
        'pg-filter-row',
        $renderThemeClass('filter-row', 'bg-zinc-100/70 dark:bg-zinc-800/70'),
    ])
    x-show="showFilters"
    x-cloak
>
    @foreach ($columns as $column)
        @if ($column->type !== 'actions')
            <flux:table.cell
                @class($renderThemeClass('filter-row.td'))
                wire:key="{{ $columnKey($column) }}-filter"
            >
                {!! $renderFilter($column) !!}
            </flux:table.cell>
        @else
            <flux:table.cell
                @class([
                    'pg-filter-row__actions',
                    $renderThemeClass('filter-row.actions'),
                ])
                wire:key="{{ $columnKey($column) }}-filter"
            >
                <div class="flex items-center justify-end">
                    {!! $renderTheme('concerns.filtering.toolbar.reset-button') !!}
                </div>
            </flux:table.cell>
        @endif
    @endforeach
</flux:table.row>
