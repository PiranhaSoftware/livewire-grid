<div
    role="alert"
    @class([
        'pg-filters__errors',
        $renderThemeClass('filters.errors', 'text-error mt-1 text-xs'),
    ])
>
    @foreach ($messages as $message)
        <p>{{ $message }}</p>
    @endforeach
</div>
