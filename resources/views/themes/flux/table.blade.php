<div
    id="{{ $tableName }}"
    @class($renderThemeClass('table.outer-container'))
>
    <flux:table
        @class($renderThemeClass('table'))
        :paginate="$hasPages ? $dataset : null"
        :pagination:scroll-to="$scrollToTopOnPagination ? ('#' . $tableName) : null"
        :container:class="$renderThemeClass('table.container')"
    >
        {!! $renderTheme('table.thead') !!}
        {!! $renderTheme('table.tbody') !!}
    </flux:table>
</div>
