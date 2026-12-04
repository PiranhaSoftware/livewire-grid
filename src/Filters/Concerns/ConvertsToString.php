<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Concerns;

use Stringable;

use function array_filter;
use function array_map;
use function array_unique;
use function array_values;
use function is_array;
use function is_scalar;
use function is_string;

/**
 * @api
 */
trait ConvertsToString
{
    protected function toNullableString(mixed $value): ?string
    {
        if (is_string($value)) {
            return $value;
        }

        if (is_scalar($value) || $value instanceof Stringable) {
            return (string) $value;
        }

        return null;
    }

    /**
     * @return list<non-empty-string>
     */
    protected function toStringList(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $strings = array_map($this->toNullableString(...), $value);

        // @mago-expect analysis:invalid-return-statement false positive
        return array_filter(
            $strings,
            static fn (?string $item): bool => is_string($item) && $item !== '',
        )
            |> array_unique(...)
            |> array_values(...);
    }
}
