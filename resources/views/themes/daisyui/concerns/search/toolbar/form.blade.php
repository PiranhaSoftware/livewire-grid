<form
    @class([
        'pg-search',
        $renderThemeClass('search', 'flex items-center'),
    ])
    wire:submit="search"
>
    <span
        role="status"
        @class([
            'pg-search__loading',
            $renderThemeClass('search.loading', 'mr-2'),
        ])
        wire:loading
        wire:target="query, search"
    >
        <span class="loading loading-spinner loading-xs text-base-content"></span>
        <span class="sr-only">{{ __('Searching...') }}</span>
    </span>
    <input
        type="text"
        @class([
            'pg-search__input',
            $renderThemeClass('search.input', 'input input-sm'),
        ])
        wire:model.live="query"
        placeholder="{{ __('Search') }}"
    >
    <button
        type="submit"
        @class([
            'pg-search__submit',
            $renderThemeClass('search.submit', 'hidden'),
        ])
    >{{ __('Search') }}</button>
</form>
