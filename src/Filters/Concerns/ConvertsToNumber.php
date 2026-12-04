<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Concerns;

use Stringable;

use function is_float;
use function is_int;
use function is_numeric;
use function is_scalar;
use function trim;

/**
 * @api
 */
trait ConvertsToNumber
{
    protected function toNumber(mixed $value): int|float|null
    {
        if (is_int($value) || is_float($value)) {
            return $value;
        }

        if (is_scalar($value) || $value instanceof Stringable) {
            $value = trim((string) $value);

            // @mago-expect lint:no-redundant-math
            return is_numeric($value) ? $value + 0 : null;
        }

        return null;
    }
}
