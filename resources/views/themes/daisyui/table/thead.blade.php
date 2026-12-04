<thead @class($renderThemeClass('table.thead'))>
    <tr>
        @foreach ($columns as $column)
            <th
                @class([
                    $renderThemeClass('table.thead.th', 'bg-base-300 text-base-content'),
                    $column->label->renderClass(),
                ])
                wire:key="{{ $columnKey($column) }}"
                scope="col"
            >
                <div class="flex items-center justify-between">
                    {!! $renderTheme('table.column-label', compact('column')) !!}
                </div>
            </th>
        @endforeach
    </tr>
    @if ($hasConcern('filtering'))
        {!! $renderTheme('concerns.filtering.table.row') !!}
    @endif
</thead>
