<thead @class(
    $renderThemeClass(
        'table.thead',
        'bg-grid-200 text-grid-content border-grid-300 border-b sticky top-0 z-10'))>
    <tr>
        @foreach ($columns as $column)
            <th
                @class([
                    $renderThemeClass('table.thead.th', 'px-4 py-3 font-medium'),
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
