@if ($hasPages)
    <tfoot @class($renderThemeClass('table.tfoot', 'sticky-bottom'))>
        <tr>
            <td
                @class([
                    'pg-pagination',
                    $renderThemeClass('table.tfoot.tr.td', 'border-bottom-0'),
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
