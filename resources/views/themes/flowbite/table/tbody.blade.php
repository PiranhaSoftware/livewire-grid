<tbody @class($renderThemeClass('table.tbody'))>
    @foreach ($dataset as $row)
        <tr
            @class(
                $renderThemeClass(
                    'table.tbody.tr',
                    'bg-neutral-primary border-default border-b last:border-b-0'))
            wire:key="{{ $rowKey($row) }}"
        >
            @foreach ($columns as $column)
                <td
                    @class([
                        $renderThemeClass('table.tbody.tr.td', 'px-6 py-3'),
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
