@if ($hasPages)
    <tfoot @class($renderThemeClass('table.tfoot'))>
        <tr @class($renderThemeClass('table.tfoot.tr', 'bg-base-300 text-base-content'))>
            <td
                @class([
                    'pg-pagination',
                    $renderThemeClass('table.tfoot.tr.td', 'py-2'),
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
