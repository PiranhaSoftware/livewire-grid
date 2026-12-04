<span class="tags d-inline-flex align-items-center me--1 ms--1 flex-wrap">
    @foreach ($tags as $tag)
        @php
            $style = match ($tag->style ?? null) {
                'danger' => 'badge theme-danger',
                'warning' => 'badge theme-warning',
                'success' => 'badge theme-success',
                'info' => 'badge theme-info',
                'neutral' => 'badge theme-inverse badge-subtle',
                'ghost' => 'badge badge-subtle',
                'primary' => 'badge theme-primary',
                'secondary' => 'badge theme-secondary',
                'accent' => 'badge theme-accent',
                'inverse' => 'badge theme-inverse',
                false => '', // no style
                default => 'badge',
            };

            $size = match ($tag->size ?? null) {
                'sm' => 'fs-xs',
                'md' => 'fs-sm',
                'lg' => 'fs-md',
                false => '', // no size
                default => 'fs-xs',
            };
        @endphp
        <span
            @class([
                'pg-components__tags__tag',
                $renderThemeClass('components.tags.tag', 'mx-1 mb-1'),
                $style,
                $size,
                $tag->class ?? null,
            ])
            {!! $generateAttributes($tag, ['text', 'style', 'color', 'size', 'class']) !!}
        >{{ $tag->text }}</span>
    @endforeach
</span>
