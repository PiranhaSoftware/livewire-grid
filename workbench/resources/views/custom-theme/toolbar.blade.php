@if (count($dataset) > 0 || ($hasActiveFilters ?? false) || ($hasActiveSearch ?? false))
    <div @class([
        'pg-toolbar',
        $renderThemeClass('toolbar', 'mb-4 flex items-center'),
    ])>
        <div class="badge badge-primary mr-2">Custom Theme Applied</div>

        @if ($hasConcern('filtering') || $hasConcern('advanced-filtering'))
            <div @class([
                'pg-toolbar__filtering',
                $renderThemeClass('toolbar.filtering', 'flex items-center space-x-2'),
            ])>
                @if ($hasConcern('filtering'))
                    {!! $renderTheme('concerns.filtering.toolbar.toggle-button') !!}
                @endif
                {!! $renderTheme('concerns.filtering.toolbar.reset-button') !!}
            </div>
        @endif
        @if ($hasConcern('search'))
            <div @class([
                'pg-toolbar__search',
                $renderThemeClass('toolbar.search', 'ml-auto pl-2'),
            ])>
                {!! $renderTheme('concerns.search.toolbar.form') !!}
            </div>
        @endif
    </div>
@endif
