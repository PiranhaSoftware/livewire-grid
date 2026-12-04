<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Concerns;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use InvalidArgumentException;
use Stringable;

use function is_string;
use function preg_match;
use function sprintf;
use function str_contains;
use function trim;

/**
 * @api
 */
trait ConvertsToTime
{
    abstract protected function timeFormat(): string;

    protected function toNullableTime(mixed $value): ?string
    {
        if ($value instanceof DateTimeInterface) {
            return CarbonImmutable::instance($value)->format($this->timeFormat());
        }

        if (!is_string($value) && !$value instanceof Stringable) {
            return null;
        }

        $value = trim((string) $value);

        $parts = [];

        if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2}(?:\.\d+)?)?$/', $value, $parts) === 1) {
            // @mago-expect analysis:possibly-undefined-int-array-index does though
            $hours = (int) $parts[1];
            // @mago-expect analysis:possibly-undefined-int-array-index does though
            $minutes = (int) $parts[2];

            return $hours < 24 && $minutes < 60 ? sprintf('%02d:%02d', $hours, $minutes) : null;
        }

        if (!str_contains($value, ':')) {
            return null;
        }

        try {
            return CarbonImmutable::parse($value)->format($this->timeFormat());
        } catch (InvalidArgumentException) {
            return null;
        }
    }
}
