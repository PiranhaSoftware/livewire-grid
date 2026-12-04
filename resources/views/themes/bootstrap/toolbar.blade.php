@if (count($dataset) > 0 || ($hasActiveFilters ?? false) || ($hasActiveSearch ?? false))
    <div @class([
        'pg-toolbar',
        $renderThemeClass('toolbar', 'd-flex align-items-center mb-5'),
    ])>
        @if ($hasConcern('filtering') || $hasConcern('advanced-filtering'))
            <div @class([
                'pg-toolbar__filtering',
                $renderThemeClass(
                    'toolbar.filtering',
                    'd-flex align-items-center space-x-3'),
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
                $renderThemeClass('toolbar.search', 'ms-auto ps-3'),
            ])>
                {!! $renderTheme('concerns.search.toolbar.form') !!}
            </div>
        @endif
    </div>
@endif
