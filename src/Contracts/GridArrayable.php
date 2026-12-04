<?php

declare(strict_types=1);

namespace Piranha\Grid\Contracts;

/**
 * @api
 */
interface GridArrayable
{
    /**
     * @return array<array-key, mixed>
     */
    public function toGridArray(): array;
}
