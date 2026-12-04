<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Contracts;

/**
 * @api
 */
interface MatchesValue
{
    public function matches(mixed $value, string $operator, mixed $expected): bool;
}
