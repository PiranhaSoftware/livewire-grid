<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Contracts;

use InvalidArgumentException;

/**
 * @api
 */
interface AcceptsParams
{
    /**
     * @return array<string, mixed>
     */
    public function constraints(): array;

    /**
     *
     * @param array<string, mixed> $params
     *
     * @throws InvalidArgumentException
     */
    public function withParams(array $params): static;
}
