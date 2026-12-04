<div
    role="alert"
    @class([
        'pg-filters__errors',
        $renderThemeClass('filters.errors', 'text-danger small mt-1'),
    ])
>
    @foreach ($messages as $message)
        <p class="mb-0">{{ $message }}</p>
    @endforeach
</div>
