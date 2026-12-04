<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Concerns;

use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;

use function array_keys;
use function in_array;

/**
 * @api
 */
trait ChecksOperators
{
    abstract public function filterName(): string;

    /**
     * @return array<string, string> name => label
     */
    abstract protected function operators(): array;

    protected function checkOperator(string $operator): void
    {
        if (!in_array($operator, array_keys($this->operators()), strict: true)) {
            throw new OperatorNotSupportedException($operator, $this->filterName(), array_keys($this->operators()));
        }
    }
}
