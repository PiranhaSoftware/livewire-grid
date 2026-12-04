<span @class([
    'pg-components__tags',
    $renderThemeClass(
        'components.tags',
        '-m-0.5 inline-flex flex-wrap items-center'),
])>
    @foreach ($tags as $tag)
        @php
            $style = match ($tag->style ?? null) {
                'danger' => 'bg-red-700 text-white',
                'warning' => 'bg-yellow-700 text-white',
                'success' => 'bg-green-700 text-white',
                'info' => 'bg-blue-700 text-white',
                'neutral' => 'bg-grid-neutral text-grid-neutral-content',
                'ghost' => 'bg-grid-100 text-grid-content',
                'primary' => 'bg-grid-primary text-grid-primary-content',
                'secondary' => 'bg-grid-secondary text-grid-secondary-content',
                'accent' => 'bg-grid-accent text-grid-accent-content',
                false => '', // no style
                default => 'bg-grid-300 text-grid-content',
            };

            $padding = 'px-1 py-0.5';

            $size = match ($tag->size ?? null) {
                'sm' => 'text-xs ' . $padding,
                'md' => 'text-sm ' . $padding,
                'lg' => 'text-base ' . $padding,
                false => '', //no size
                default => 'text-xs ' . $padding,
            };
        @endphp
        <span
            @class([
                'pg-components__tags__tag',
                $renderThemeClass(
                    'components.tags.tag',
                    'text-nowrap m-0.5 inline-flex rounded'),
                $style,
                $size,
                $tag->class ?? null,
            ])
            {!! $generateAttributes($tag, ['text', 'style', 'color', 'size', 'class']) !!}
        >{{ $tag->text }}</span>
    @endforeach
</span>
