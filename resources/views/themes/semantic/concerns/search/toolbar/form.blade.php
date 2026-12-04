<form
    @class(['pg-search', $renderThemeClass('search')])
    wire:submit="search"
>
    <input
        type="text"
        @class(['pg-search__input', $renderThemeClass('search.input')])
        wire:model.live="query"
    >
    <button
        type="submit"
        @class(['pg-search__submit', $renderThemeClass('search.submit')])
    >{{ __('Search') }}</button>
</form>
