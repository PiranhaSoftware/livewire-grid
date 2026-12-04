<tbody @class($renderThemeClass('table.tbody'))>
    @foreach ($dataset as $row)
        <flux:table.row
            wire:key="{{ $rowKey($row) }}"
            @class($renderThemeClass('table.tbody.tr'))
        >
            @foreach ($columns as $column)
                <flux:table.cell
                    @class([
                        $renderThemeClass('table.tbody.tr.td'),
                        $column->renderClass(),
                    ])
                    wire:key="{{ $rowKey($row, $column) }}"
                >
                    {!! $renderTheme('table.column-value', compact('row', 'column')) !!}
                </flux:table.cell>
            @endforeach
        </flux:table.row>
    @endforeach
</tbody>
