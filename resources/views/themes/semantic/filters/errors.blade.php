<div
    role="alert"
    @class(['pg-filters__errors', $renderThemeClass('filters.errors')])
>
    @foreach ($messages as $message)
        <p>{{ $message }}</p>
    @endforeach
</div>
