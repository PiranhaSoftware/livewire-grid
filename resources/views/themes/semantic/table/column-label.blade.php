@if ($hasConcern('sorting') && $column->sortable)
    {!! $renderTheme('concerns.sorting.label', compact('column')) !!}
@else
    {!! $renderLabel($column->label, $column) !!}
@endif
@if ($hasConcern('advanced-filtering') && $column->filter !== null)
    {!! $renderTheme('concerns.advanced-filtering.modal.show-button', compact('column')) !!}
@endif
