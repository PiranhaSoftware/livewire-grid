@if ($hasPages)
    <tfoot @class($renderThemeClass('table.tfoot'))>
        <tr @class($renderThemeClass('table.tfoot.tr'))>
            <td
                @class(['pg-pagination', $renderThemeClass('table.tfoot.tr.td')])
                colspan="{{ $columns->count() }}"
            >
                {!! $dataset->links(
                    data: array_filter([
                        'scrollTo' => $scrollToTopOnPagination ? '#' . $tableName : null,
                    ]),
                ) !!}
            </td>
        </tr>
    </tfoot>
@endif
