<div
    role="alert"
    @class([
        'pg-filters__errors',
        $renderThemeClass(
            'filters.errors',
            'mt-1 text-xs text-red-600 dark:text-red-400'),
    ])
>
    @foreach ($messages as $message)
        <p>{{ $message }}</p>
    @endforeach
</div>
