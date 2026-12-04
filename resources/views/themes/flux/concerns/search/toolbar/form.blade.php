<form
    @class([
        'pg-search',
        $renderThemeClass('search', 'flex items-center'),
    ])
    wire:submit="search"
>
    <flux:input
        type="text"
        @class(['pg-search__input', $renderThemeClass('search.input')])
        size="sm"
        wire:model.live="query"
        placeholder="{{ __('Search') }}"
    />

    <button
        type="submit"
        @class([
            'pg-search__submit',
            $renderThemeClass('search.submit', 'hidden'),
        ])
    >{{ __('Search') }}</button>
</form>
