<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Exceptions;

use LogicException;

use function implode;

final class OperatorNotSupportedException extends LogicException
{
    /**
     * @param list<string> $available
     */
    public function __construct(string $operator, string $filter, array $available = [])
    {
        parent::__construct(
            "Operator '{$operator}' is not supported by filter type '{$filter}'. "
            . 'The available operators are: '
            . implode(', ', $available)
            . '.',
        );
    }
}
