<?php

declare(strict_types=1);

namespace Workbench\App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

final class DemoData
{
    private const array CITIES = ['London', 'Paris', 'Berlin', 'Madrid', 'Rome', 'Lisbon', 'Vienna'];

    private const array FIRST_NAMES = [
        'Alice',
        'Bob',
        'Carol',
        'Dave',
        'Erin',
        'Frank',
        'Grace',
        'Heidi',
        'Ivan',
        'Judy',
        'Karl',
        'Liam',
    ];

    private const array LAST_NAMES = ['Archer', 'Baker', 'Chen', 'Dunn', 'Estes', 'Fox', 'Gray'];

    private const array ROLES = ['admin', 'editor', 'author', 'billing', 'support'];

    private const array STATUSES = ['active', 'pending', 'suspended', 'invited'];

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function rows(int $count = 42): Collection
    {
        $now = Carbon::now();
        $rows = [];

        for ($i = 0; $i < $count; $i++) {
            $first = self::FIRST_NAMES[$i % count(self::FIRST_NAMES)];
            $last = self::LAST_NAMES[intdiv($i, count(self::FIRST_NAMES)) % count(self::LAST_NAMES)];
            $username = strtolower("{$first}.{$last}");

            $rows[] = [
                'id' => $i + 1,
                'name' => "{$first} {$last}",
                'email' => "{$username}@example.com",
                'website' => "https://{$username}.example.com",
                'city' => self::CITIES[$i % count(self::CITIES)],
                'status' => self::STATUSES[$i % count(self::STATUSES)],
                'roles' => array_values(array_unique([
                    self::ROLES[$i % count(self::ROLES)],
                    self::ROLES[(($i * 3) + 1) % count(self::ROLES)],
                ])),
                'score' => ($i * 37) % 101,
                'joined' => $now
                    ->copy()
                    ->subDays(($i * 13) + 3)
                    ->subHours($i)
                    ->toDateTimeString(),
                'notes' => ($i % 3) === 0 ? null : "Note {$i}",
                'verified' => ($i % 3) !== 1,
                'shift_start' => sprintf('%02d:%02d:00', 6 + (($i * 5) % 16), ($i * 15) % 60),
            ];
        }

        return collect($rows);
    }
}

