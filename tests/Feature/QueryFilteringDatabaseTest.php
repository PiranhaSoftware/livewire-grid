<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Tests\Support\AdvancedFilteringGrid;
use Piranha\Grid\Tests\Support\FilteringGrid;
use Piranha\Grid\Tests\Support\GridHarness;
use Workbench\App\Models\DemoUser;
use Workbench\App\Support\DemoData;
use Workbench\App\Support\DemoDatabase;

beforeEach(function () {
    // tempnam() creates the empty file that SQLite needs
    config([
        'database.connections.' . DemoDatabase::CONNECTION => [
            ...DemoDatabase::connection(),
            'database' => tempnam(sys_get_temp_dir(), prefix: 'piranha-grid-test-'),
        ],
    ]);
});

afterEach(function () {
    $path = config('database.connections.' . DemoDatabase::CONNECTION . '.database');

    if (is_string($path)) {
        // @mago-expect lint:no-error-control-operator
        @unlink($path);
    }
});

/**
 * @return Collection<int, array<string, mixed>>
 */
function seeded_rows(): Collection
{
    return DemoData::rows(200);
}

/**
 * @param class-string<GridHarness> $grid
 * @param Closure(Testable): mixed $arrange
 *
 * @return list<int>
 */
function matching_ids(string $grid, Closure $arrange): array
{
    DemoDatabase::ensure();

    $ids = [];

    $testable = grid(
        $grid,
        configure: function () {
            $this->column('id', 'ID');
            $this->column('name', 'Name')->filter('Name');
            $this->column('status', 'Status')->filter('Status', 'select');
            $this->column('score', 'Score')->filter('Score', 'number');
            $this->column('verified', 'Verified')->filter('Verified', 'boolean');
            $this->column('joined', 'Joined')->filter('Joined', 'date');
            $this->column('shift_start', 'Shift start')->filter('Shift start', 'time');
            $this
                ->column('roles', 'Roles')
                ->filter('Roles', 'select')
                ->using(static function (
                    EloquentBuilder|QueryBuilder $query,
                    string $field,
                    string $operator,
                    mixed $value,
                ) {
                    $query->whereRaw("exists (select 1 from json_each({$field}) where json_each.value = ?)", [$value]);
                });
        },
        dataset: function () use (&$ids) {
            $query = DemoUser::query();

            $this->applyQueryFilters($query);

            $ids = $query
                ->orderBy('id')
                ->pluck('id')
                ->map(intval(...))
                ->all();

            return [];
        },
    );

    $arrange($testable);

    return $ids;
}

function simple_ids(Closure $arrange): array
{
    return matching_ids(FilteringGrid::class, $arrange);
}

function advanced_ids(Closure $arrange): array
{
    return matching_ids(AdvancedFilteringGrid::class, $arrange);
}

function seed_joined_boundaries(): void
{
    DemoUser::query()->whereNotIn('id', [1, 2, 3, 4, 5])->update(['joined' => '2000-01-01 12:00:00']);
    DemoUser::query()->whereKey(1)->update(['joined' => '2026-03-09 23:59:59']);
    DemoUser::query()->whereKey(2)->update(['joined' => '2026-03-10 00:00:00']);
    DemoUser::query()->whereKey(3)->update(['joined' => '2026-03-10 12:00:00']);
    DemoUser::query()->whereKey(4)->update(['joined' => '2026-03-10 23:59:59']);
    DemoUser::query()->whereKey(5)->update(['joined' => '2026-03-11 00:00:00']);
}

/**
 * @param Closure(string): bool $test Y-m-d
 *
 * @return list<int>
 */
function expected_joined_ids(Closure $test): array
{
    return DemoUser::query()
        ->orderBy('id')
        ->pluck('joined', 'id')
        ->filter(static fn (string $joined): bool => $test(substr($joined, offset: 0, length: 10)))
        ->keys()
        ->map(intval(...))
        ->values()
        ->all();
}

function seed_shift_boundaries(): void
{
    DemoUser::query()->whereNotIn('id', [1, 2, 3, 4, 5, 6, 7])->update(['shift_start' => '03:00:00']);
    DemoUser::query()->whereKey(1)->update(['shift_start' => '09:59:59']);
    DemoUser::query()->whereKey(2)->update(['shift_start' => '10:00:00']);
    DemoUser::query()->whereKey(3)->update(['shift_start' => '10:30:00']);
    DemoUser::query()->whereKey(4)->update(['shift_start' => '10:30:59']);
    DemoUser::query()->whereKey(5)->update(['shift_start' => '10:31:00']);
    DemoUser::query()->whereKey(6)->update(['shift_start' => '23:30:00']);
    DemoUser::query()->whereKey(7)->update(['shift_start' => '01:15:00']);
}

/**
 * @param Closure(string): bool $test H:i
 *
 * @return list<int>
 */
function expected_shift_ids(Closure $test): array
{
    return DemoUser::query()
        ->orderBy('id')
        ->pluck('shift_start', 'id')
        ->filter(static fn (string $time): bool => $test(substr($time, offset: 0, length: 5)))
        ->keys()
        ->map(intval(...))
        ->values()
        ->all();
}

/**
 * @param Closure(array<string, mixed>): bool $test
 *
 * @return list<int>
 */
function expected_ids(Closure $test): array
{
    return seeded_rows()
        ->filter($test)
        ->pluck('id')
        ->map(intval(...))
        ->values()
        ->all();
}

describe('the demo database', function () {
    it('is created and seeded once', function () {
        DemoDatabase::ensure();
        DemoDatabase::ensure();

        expect(DemoUser::query()->count())->toBe(200);
    });

    it('returns every row when there are no filters', function () {
        expect(simple_ids(fn (Testable $grid) => $grid))->toBe(expected_ids(static fn () => true));
    });
});

describe('simple mode', function () {
    it('filters text, ignoring case', function () {
        $ids = simple_ids(fn (Testable $grid) => $grid->set('filters.name.value', 'AN'));

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_ids(static fn (array $row) => str_contains(strtolower($row['name']), 'an')));
    });

    it('matches like wildcards literally', function () {
        expect(simple_ids(fn (Testable $grid) => $grid->set('filters.name.value', '%')))
            ->toBeEmpty()
            ->and(simple_ids(fn (Testable $grid) => $grid->set('filters.name.value', '_')))
            ->toBeEmpty();
    });

    it('filters a select', function () {
        $ids = simple_ids(fn (Testable $grid) => $grid->set('filters.status.value', 'active'));

        expect($ids)->not->toBeEmpty()->toBe(expected_ids(static fn (array $row) => $row['status'] === 'active'));
    });

    it('filters a boolean, both ways', function (string $input, bool $expected) {
        $ids = simple_ids(fn (Testable $grid) => $grid->set('filters.verified.value', $input));

        expect($ids)->not->toBeEmpty()->toBe(expected_ids(static fn (array $row) => $row['verified'] === $expected));
    })->with([
        'yes' => ['1', true],
        'no' => ['0', false],
    ]);

    it('filters a number between two bounds, inclusively', function () {
        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.score.value.min', '20')
                ->set('filters.score.value.max', '40'),
        );

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_ids(static fn (array $row) => $row['score'] >= 20 && $row['score'] <= 40));
    });

    it('filters a number with an open bound', function () {
        $ids = simple_ids(fn (Testable $grid) => $grid->set('filters.score.value.min', '90'));

        expect($ids)->not->toBeEmpty()->toBe(expected_ids(static fn (array $row) => $row['score'] >= 90));
    });

    it('can filter inside a JSON column with using()', function () {
        $ids = simple_ids(fn (Testable $grid) => $grid->set('filters.roles.value', 'admin'));

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_ids(static fn (array $row) => in_array('admin', $row['roles'], strict: true)));
    });

    it('requires every field to match', function () {
        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.status.value', 'active')
                ->set('filters.verified.value', '1')
                ->set('filters.score.value.min', '50'),
        );

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_ids(
                static fn (array $row) => $row['status'] === 'active' && $row['verified'] && $row['score'] >= 50,
            ));
    });
});

describe('advanced mode', function () {
    it('requires every row to match in "and" mode', function () {
        $ids = advanced_ids(
            fn (Testable $grid) => $grid
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'a')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'e'),
        );

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_ids(static function (array $row) {
                $name = strtolower($row['name']);

                return str_contains($name, 'a') && str_contains($name, 'e');
            }));
    });

    it('requires any row to match in "or" mode', function () {
        $ids = advanced_ids(
            fn (Testable $grid) => $grid
                ->set('modes.name', 'or')
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'alice')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'bob'),
        );

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_ids(static function (array $row) {
                $name = strtolower($row['name']);

                return str_contains($name, 'alice') || str_contains($name, 'bob');
            }));
    });

    it('keeps an "or" group from widening other fields', function () {
        $ids = advanced_ids(
            fn (Testable $grid) => $grid
                ->set('modes.name', 'or')
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'alice')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'bob')
                ->call('addFilter', 'verified')
                ->set('filters.verified.0.value', '1'),
        );

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_ids(static function (array $row) {
                $name = strtolower($row['name']);

                return (str_contains($name, 'alice') || str_contains($name, 'bob')) && $row['verified'];
            }));
    });

    it('keeps a row that adds several conditions together', function () {
        $ids = advanced_ids(
            fn (Testable $grid) => $grid
                ->set('modes.score', 'or')
                ->call('addFilter', 'score')
                ->set('filters.score.0.value.min', '10')
                ->set('filters.score.0.value.max', '20')
                ->call('addFilter', 'score')
                ->set('filters.score.1.operator', 'min')
                ->set('filters.score.1.value.min', '90'),
        );

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_ids(
                static fn (array $row) => $row['score'] >= 10 && $row['score'] <= 20 || $row['score'] >= 90,
            ));
    });
});

describe('dates', function () {
    // @mago-expect lint:prefer-first-class-callable
    beforeEach(fn () => DemoDatabase::ensure());

    it('includes the whole of the last day with until', function () {
        seed_joined_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.joined.operator', 'until')
                ->set('filters.joined.value.to', '2026-03-10'),
        );

        expect($ids)
            ->toContain(2, 3, 4)
            ->not
            ->toContain(5)
            ->toBe(expected_joined_ids(static fn (string $day) => $day <= '2026-03-10'));
    });

    it('starts at the beginning of the first day with from', function () {
        seed_joined_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.joined.operator', 'from')
                ->set('filters.joined.value.from', '2026-03-10'),
        );

        expect($ids)
            ->toContain(2, 3, 4, 5)
            ->not
            ->toContain(1)
            ->toBe(expected_joined_ids(static fn (string $day) => $day >= '2026-03-10'));
    });

    it('matches only the day with on', function () {
        seed_joined_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.joined.operator', 'on')
                ->set('filters.joined.value.from', '2026-03-10'),
        );

        expect($ids)->toBe([2, 3, 4])->toBe(expected_joined_ids(static fn (string $day) => $day === '2026-03-10'));
    });

    it('filters between two days, inclusively', function () {
        seed_joined_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.joined.value.from', '2026-03-10')
                ->set('filters.joined.value.to', '2026-03-10'),
        );

        expect($ids)->toBe([2, 3, 4]);

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.joined.value.from', '2026-03-09')
                ->set('filters.joined.value.to', '2026-03-11'),
        );

        expect($ids)
            ->toContain(1, 2, 3, 4, 5)
            ->toBe(expected_joined_ids(static fn (string $day) => $day >= '2026-03-09' && $day <= '2026-03-11'));
    });

    it('filters with an open end', function () {
        // the generated dates go back about seven years from today
        $from = now()->subYears(2)->format('Y-m-d');

        $ids = simple_ids(fn (Testable $grid) => $grid->set('filters.joined.value.from', $from));

        expect($ids)
            ->not
            ->toBeEmpty()
            ->toBe(expected_joined_ids(static fn (string $day) => $day >= $from))
            ->and(count($ids))
            ->toBeLessThan(200);
    });

    it('combines with other filters', function () {
        seed_joined_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.joined.operator', 'on')
                ->set('filters.joined.value.from', '2026-03-10')
                ->set('filters.verified.value', '1'),
        );

        $expected = DemoUser::query()
            ->where('verified', true)
            ->whereIn('id', [2, 3, 4])
            ->orderBy('id')
            ->pluck('id')
            ->map(intval(...))
            ->all();

        expect($ids)->toBe($expected);
    });

    it('ranges over days in advanced mode', function () {
        seed_joined_boundaries();

        $ids = advanced_ids(
            fn (Testable $grid) => $grid
                ->call('addFilter', 'joined')
                ->set('filters.joined.0.operator', 'until')
                ->set('filters.joined.0.value.to', '2026-03-10'),
        );

        expect($ids)->toContain(4)->not->toContain(5);
    });
});

describe('times', function () {
    // @mago-expect lint:prefer-first-class-callable
    beforeEach(fn () => DemoDatabase::ensure());

    it('includes the whole of the last minute with until', function () {
        seed_shift_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.shift_start.operator', 'until')
                ->set('filters.shift_start.value.to', '10:30'),
        );

        expect($ids)
            ->toContain(3, 4)
            ->not
            ->toContain(5, 6)
            ->toBe(expected_shift_ids(static fn (string $time) => $time <= '10:30'));
    });

    it('starts at the beginning of the first minute with from', function () {
        seed_shift_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.shift_start.operator', 'from')
                ->set('filters.shift_start.value.from', '10:00'),
        );

        expect($ids)
            ->toBe([2, 3, 4, 5, 6])
            ->toBe(expected_shift_ids(static fn (string $time) => $time >= '10:00'));
    });

    it('filters between two times, inclusively', function () {
        seed_shift_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.shift_start.value.from', '10:00')
                ->set('filters.shift_start.value.to', '10:30'),
        );

        expect($ids)->toBe([2, 3, 4]);
    });

    it('filters a range that runs over midnight', function () {
        seed_shift_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.shift_start.value.from', '22:00')
                ->set('filters.shift_start.value.to', '02:00'),
        );

        expect($ids)->toBe([6, 7]);
    });

    it('matches every row up to the last minute of the day', function () {
        seed_shift_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.shift_start.operator', 'until')
                ->set('filters.shift_start.value.to', '23:59'),
        );

        expect($ids)->toHaveCount(200);
    });

    it('does not widen other filters with a range over midnight', function () {
        seed_shift_boundaries();

        $ids = simple_ids(
            fn (Testable $grid) => $grid
                ->set('filters.shift_start.value.from', '22:00')
                ->set('filters.shift_start.value.to', '02:00')
                ->set('filters.verified.value', '1'),
        );

        $expected = DemoUser::query()
            ->where('verified', true)
            ->whereIn('id', [6, 7])
            ->orderBy('id')
            ->pluck('id')
            ->map(intval(...))
            ->all();

        expect($ids)->toBe($expected);
    });

    it('filters times in advanced mode', function () {
        seed_shift_boundaries();

        $ids = advanced_ids(
            fn (Testable $grid) => $grid
                ->call('addFilter', 'shift_start')
                ->set('filters.shift_start.0.operator', 'until')
                ->set('filters.shift_start.0.value.to', '10:30'),
        );

        expect($ids)->toContain(4)->not->toContain(5);
    });
});
