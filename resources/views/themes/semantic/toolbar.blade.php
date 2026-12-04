@if (count($dataset) > 0 || ($hasActiveFilters ?? false) || ($hasActiveSearch ?? false))
    <div @class(['pg-toolbar', $renderThemeClass('toolbar')])>
        @if ($hasConcern('filtering') || $hasConcern('advanced-filtering'))
            <div @class([
                'pg-toolbar__filtering',
                $renderThemeClass('toolbar.filtering'),
            ])>
                @if ($hasConcern('filtering'))
                    {!! $renderTheme('concerns.filtering.toolbar.toggle-button') !!}
                @endif
                {!! $renderTheme('concerns.filtering.toolbar.reset-button') !!}
            </div>
        @endif
        @if ($hasConcern('search'))
            <div @class(['pg-toolbar__search', $renderThemeClass('toolbar.search')])>
                {!! $renderTheme('concerns.search.toolbar.form') !!}
            </div>
        @endif
    </div>
@endif
