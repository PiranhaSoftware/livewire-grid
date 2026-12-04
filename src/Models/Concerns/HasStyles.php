<?php

declare(strict_types=1);

namespace Piranha\Grid\Models\Concerns;

use Illuminate\Support\Arr;

/**
 * @internal
 */
trait HasStyles
{
    /**
     * @var array<string, bool>|array<int, string|int>
     */
    public array $classes = [];

    /**
     * @param array<string, bool>|array<int, string|int>|string $classes
     */
    public function class(string|array $classes = []): self
    {
        $this->classes = $this->wrapClasses($classes);

        return $this;
    }

    /**
     * @param array<string, bool>|array<int, string|int>|string $classes
     */
    public function renderClass(string|array $classes = []): string
    {
        // @mago-expect analysis:possibly-invalid-argument false positive
        return Arr::toCssClasses([...$this->classes, ...$this->wrapClasses($classes)]);
    }

    /**
     * @param array<string, bool>|array<int, string|int>|string $classes
     *
     * @return array<string, bool>|array<int, string|int>
     */
    protected function wrapClasses(string|array $classes = []): array
    {
        // @mago-expect analysis:invalid-return-statement mago see an array in an array
        return Arr::wrap($classes);
    }
}
