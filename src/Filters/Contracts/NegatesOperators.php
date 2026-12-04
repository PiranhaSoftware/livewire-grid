<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Contracts;

/**
 * Declares operators that negate another operator.
 *
 * @api
 */
interface NegatesOperators
{
    /**
     * @return array<string, string> negated operator => positive operator
     */
    public function negatedOperators(): array;
}
