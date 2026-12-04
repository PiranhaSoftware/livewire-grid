<span @class([
    'pg-components__tags',
    $renderThemeClass(
        'components.tags',
        '-m-0.5 inline-flex flex-wrap items-center'),
])>
    @foreach ($tags as $tag)
        @php
            $style = match ($tag->style ?? null) {
                'danger', 'error' => 'badge badge-error',
                'warning' => 'badge badge-warning',
                'success' => 'badge badge-success',
                'info' => 'badge badge-info',
                'neutral' => 'badge badge-neutral',
                'ghost' => 'badge badge-ghost',
                'primary' => 'badge badge-primary',
                'secondary' => 'badge badge-secondary',
                'accent' => 'badge badge-accent',
                false => '',
                default => 'badge',
            };

            $size = match ($tag->size ?? null) {
                'sm' => 'badge-sm',
                'md' => 'badge-md',
                'lg' => 'badge-lg',
                false => '',
                default => 'badge-sm',
            };

        @endphp
        <span
            @class([
                'pg-components__tags__tag',
                $renderThemeClass('components.tags.tag', 'text-nowrap m-0.5 inline-flex'),
                $style,
                $size,
                $tag->class ?? null,
            ])
            {!! $generateAttributes($tag, ['text', 'style', 'color', 'size', 'class']) !!}
        >{{ $tag->text }}</span>
    @endforeach
</span>
