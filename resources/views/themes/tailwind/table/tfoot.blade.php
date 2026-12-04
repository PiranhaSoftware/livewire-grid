@if ($hasPages)
    <tfoot @class(
        $renderThemeClass(
            'table.tfoot',
            'bg-grid-200 text-grid-content border-grid-300 border-t sticky bottom-0 z-10'))>
        <tr>
            <td
                @class([
                    'pg-pagination',
                    $renderThemeClass('table.tfoot.tr.td', 'px-4 py-3'),
                ])
                colspan="{{ $columns->count() }}"
            >
                {!! $dataset->links(
                    'piranha-grid.theme::pagination',
                    array_filter([
                        'scrollTo' => $scrollToTopOnPagination ? '#' . $tableName : null,
                    ]),
                ) !!}
            </td>
        </tr>
    </tfoot>
@endif
