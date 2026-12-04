<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

final readonly class Address
{
    public function __construct(
        public string $city,
        public string $country,
    ) {}
}
