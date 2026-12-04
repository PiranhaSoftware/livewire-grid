<thead @class($renderThemeClass('table.thead'))>
    <tr>
        @foreach ($columns as $column)
            <th
                @class([
                    $renderThemeClass('table.thead.th'),
                    $column->label->renderClass(),
                ])
                wire:key="{{ $columnKey($column) }}"
                scope="col"
            >
                {!! $renderTheme('table.column-label', compact('column')) !!}
            </th>
        @endforeach
    </tr>
    @if ($hasConcern('filtering'))
        {!! $renderTheme('concerns.filtering.table.row') !!}
    @endif
</thead>
