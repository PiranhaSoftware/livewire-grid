<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

final readonly class Person
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public int $age,
        public Address $address,
    ) {}
}
