<form
    @class([
        'pg-search',
        $renderThemeClass('search', 'd-flex align-items-center'),
    ])
    wire:submit="search"
>
    <span
        role="status"
        @class([
            'pg-search__loading',
            $renderThemeClass('search.loading', 'spinner-border me-3'),
        ])
        wire:loading
        wire:target="query, search"
    >
        <span class="visually-hidden">{{ __('Searching...') }}</span>
    </span>

    <input
        type="text"
        @class([
            'pg-search__input',
            $renderThemeClass('search.input', 'form-control form-control-sm'),
        ])
        wire:model.live="query"
        placeholder="{{ __('Search') }}"
    >

    <button
        type="submit"
        @class([
            'pg-search__submit',
            $renderThemeClass('search.submit', 'd-none'),
        ])
    >{{ __('Search') }}</button>
</form>
