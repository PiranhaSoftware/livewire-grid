<tbody @class($renderThemeClass('table.tbody'))>
    @foreach ($dataset as $row)
        <tr
            @class($renderThemeClass('table.tbody.tr'))
            wire:key="{{ $rowKey($row) }}"
        >
            @foreach ($columns as $column)
                <td
                    @class([
                        $renderThemeClass('table.tbody.tr.td'),
                        $column->renderClass(),
                    ])
                    wire:key="{{ $rowKey($row, $column) }}"
                >
                    {!! $renderTheme('table.column-value', compact('row', 'column')) !!}
                </td>
            @endforeach
        </tr>
    @endforeach
</tbody>
