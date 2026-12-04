<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Concerns;

use function filter_var;
use function is_bool;
use function is_float;
use function is_int;
use function is_string;

use const FILTER_NULL_ON_FAILURE;
use const FILTER_VALIDATE_BOOLEAN;

/**
 * @api
 */
trait ConvertsToBool
{
    private function toNullableBool(mixed $value): ?bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            // @mago-expect lint:identity-comparison
            return $value != 0;
        }

        if (is_string($value)) {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        }

        return null;
    }
}
