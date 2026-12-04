<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Concerns;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use InvalidArgumentException;
use Stringable;

use function is_int;
use function is_string;
use function trim;

/**
 * @api
 */
trait ConvertsToDate
{
    abstract protected function dateFormat(): string;

    private function toNullableDay(mixed $value): ?string
    {
        if ($value instanceof DateTimeInterface) {
            return CarbonImmutable::instance($value)->format($this->dateFormat());
        }

        if (is_int($value)) {
            return CarbonImmutable::createFromTimestamp($value)->format($this->dateFormat());
        }

        if (!is_string($value) && !$value instanceof Stringable) {
            return null;
        }

        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($value)->format($this->dateFormat());
        } catch (InvalidArgumentException) {
            return null;
        }
    }
}
