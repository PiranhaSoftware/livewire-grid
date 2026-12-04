<thead @class($renderThemeClass('table.thead', 'sticky-top bg-body'))>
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
                <div class="d-flex justify-content-between align-items-center">
                    {!! $renderTheme('table.column-label', compact('column')) !!}
                </div>
            </th>
        @endforeach
    </tr>
    @if ($hasConcern('filtering'))
        {!! $renderTheme('concerns.filtering.table.row') !!}
    @endif
</thead>
