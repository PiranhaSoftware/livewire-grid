@if ($hasPages)
    <tfoot @class(
        $renderThemeClass(
            'table.tfoot',
            'text-body bg-neutral-secondary-soft rounded-base border-default border-t text-sm sticky bottom-0 z-10'))>
        <tr>
            <td
                @class([
                    'pg-pagination',
                    $renderThemeClass('table.tfoot.tr.td', 'px-6 py-3 border-0'),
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
