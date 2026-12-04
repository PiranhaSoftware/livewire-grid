<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

final class People
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function arrays(): array
    {
        return array_map(
            static fn (Person $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'email' => $p->email,
                'age' => $p->age,
                'address' => ['city' => $p->address->city, 'country' => $p->address->country],
            ],
            self::dtos(),
        );
    }

    /**
     * @return Collection<int, Person>
     */
    public static function collection(): Collection
    {
        return collect(self::dtos());
    }

    /**
     * @return list<Person>
     */
    public static function dtos(): array
    {
        return [
            new Person(1, 'Alice Archer', 'alice@example.com', 34, new Address('London', 'UK')),
            new Person(2, 'Bob Baker', 'bob@example.com', 28, new Address('Paris', 'France')),
            new Person(3, 'Carol Chen', 'carol@example.com', 41, new Address('Berlin', 'Germany')),
            new Person(4, 'Dave Dunn', 'dave@example.com', 28, new Address('London', 'UK')),
            new Person(5, 'Erin Estes', 'erin@example.com', 52, new Address('Madrid', 'Spain')),
        ];
    }

    /**
     * @return LengthAwarePaginator<int, Person>
     */
    public static function lengthAware(int $perPage = 2, int $page = 1): LengthAwarePaginator
    {
        $all = self::dtos();

        return new LengthAwarePaginator(
            array_slice($all, ($page - 1) * $perPage, $perPage),
            count($all),
            $perPage,
            $page,
        );
    }

    /**
     * @return Paginator<int, Person>
     */
    public static function simple(int $perPage = 2, int $page = 1): Paginator
    {
        return new Paginator(
            array_slice(self::dtos(), ($page - 1) * $perPage, $perPage + 1),
            $perPage,
            $page,
        );
    }
}
