<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Tests\Support\People;
use Piranha\Grid\Tests\Support\Priority;
use Piranha\Grid\Tests\Support\SortingGrid;

/**
 * @param (Closure(): void)|null $extra
 */
function sorting_grid(?Closure $extra = null, ?Closure $dataset = null): Testable
{
    return grid(
        SortingGrid::class,
        configure: function () use ($extra) {
            $this->column('name', 'Name')->sortable();
            $this->column('age', 'Age')->sortable();
            $this->column('address.city', 'City')->field('address.city')->sortable();
            $this->column('email', 'Email'); // not sortable

            if ($extra !== null) {
                $extra->call($this);
            }
        },
        dataset: $dataset,
    );
}

/**
 * @param array<string, string> $sorts
 * @param Collection<array-key, mixed> $source
 * @param (Closure(): void)|null $columns
 *
 * @return Collection<array-key, mixed>
 */
function sort_with_keys(array $sorts, Collection $source, ?Closure $columns = null): Collection
{
    $sorted = null;

    sorting_grid(
        function () use ($sorts, $columns) {
            $this->column('country', 'Country')->sortKey(fn ($row) => data_get($row, key: 'address.country'));

            if ($columns !== null) {
                $columns->call($this);
            }

            $this->defaultSorts($sorts);
        },
        function () use (&$sorted, $source) {
            return $sorted = $this->applySortBy($source);
        },
    );

    return $sorted;
}

/**
 * @param list<array{id: int, v: mixed}> $rows
 * @param Closure(array{id: int, v: mixed}): mixed $key
 *
 * @return list<int>
 */
function sorted_ids(array $rows, Closure $key, string $dir = 'asc', bool $caseInsensitive = false): array
{
    return sort_with_keys(
        ['v' => $dir],
        collect($rows),
        fn () => $this->column('v', 'Value')->sortKey($key, $caseInsensitive),
    )
        ->pluck('id')
        ->values()
        ->all();
}

describe('defaults', function () {
    it('starts unsorted', function () {
        sorting_grid()->assertSet('sorts', []);
    });

    it('applies a default sort on first render', function () {
        sorting_grid(fn () => $this->defaultSort('name'))
            ->assertSet('sorts', ['name' => 'asc']);
    });

    it('can default to descending', function () {
        sorting_grid(fn () => $this->defaultSort('name', desc: true))
            ->assertSet('sorts', ['name' => 'desc']);
    });

    it('enables multi-sort when several defaults are given', function () {
        sorting_grid(fn () => $this->defaultSorts(['age' => 'asc', 'name' => 'desc']))
            ->assertSet('sorts', ['age' => 'asc', 'name' => 'desc'])
            ->assertViewHas('multiSort', true);
    });

    it('is single-sort unless told otherwise', function () {
        sorting_grid()->assertViewHas('multiSort', false);
    });

    it('restores the defaults when reset', function () {
        sorting_grid(fn () => $this->defaultSort('name'))
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'desc'])
            ->call('resetSorts')
            ->assertSet('sorts', ['name' => 'asc']);
    });
});

describe('toggling in single-sort mode', function () {
    it('sorts ascending first, then alternates', function () {
        sorting_grid()
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'asc'])
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'desc'])
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'asc']);
    });

    it('replaces the previous sort when another column is toggled', function () {
        sorting_grid()
            ->call('toggleSort', 'name')
            ->call('toggleSort', 'age')
            ->assertSet('sorts', ['age' => 'asc']);
    });

    it('supports dot notation fields', function () {
        sorting_grid()
            ->call('toggleSort', 'address.city')
            ->assertSet('sorts', ['address.city' => 'asc']);
    });

    it('resets to the first page', function () {
        sorting_grid()
            ->call('setPage', 3)
            ->assertSet('paginators.page', 3)
            ->call('toggleSort', 'name')
            ->assertSet('paginators.page', 1);
    });
});

describe('toggling in multi-sort mode', function () {
    it('cycles ascending, descending, then off', function () {
        // @mago-expect lint:prefer-first-class-callable
        sorting_grid(fn () => $this->multiSort())
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'asc'])
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'desc'])
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => null])
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'asc']);
    });

    it('keeps sorts on other columns, in the order they were added', function () {
        // @mago-expect lint:prefer-first-class-callable
        sorting_grid(fn () => $this->multiSort())
            ->call('toggleSort', 'name')
            ->call('toggleSort', 'age')
            ->assertSet('sorts', ['name' => 'asc', 'age' => 'asc'])
            ->call('toggleSort', 'name')
            ->assertSet('sorts', ['name' => 'desc', 'age' => 'asc']);
    });

    it('resets to the first page', function () {
        // @mago-expect lint:prefer-first-class-callable
        sorting_grid(fn () => $this->multiSort())
            ->call('setPage', 3)
            ->call('toggleSort', 'name')
            ->assertSet('paginators.page', 1);
    });
});

describe('validation', function () {
    it('rejects columns that are not sortable', function () {
        sorting_grid()
            ->call('toggleSort', 'email')
            ->assertHasErrors(['field'])
            ->assertSet('sorts', []);
    });

    it('rejects fields that are not columns', function () {
        sorting_grid()
            ->call('toggleSort', 'password')
            ->assertHasErrors(['field'])
            ->assertSet('sorts', []);
    });

    it('does not let the client set sorts directly', function () {
        // @mago-expect lint:no-literal-password
        sorting_grid()->set('sorts', ['password' => 'asc']);
    })->throws(CannotUpdateLockedPropertyException::class);
});

describe('view helpers', function () {
    it('reports the direction for a column', function () {
        sorting_grid(fn () => $this->defaultSort('name', desc: true))
            ->assertViewHas(
                'sortDir',
                fn (Closure $sortDir) => (
                    $sortDir(new Column('name', 'Name')) === 'desc'
                    && $sortDir(new Column('age', 'Age')) === null
                ),
            );
    });

    it('generates the toggle action for a column', function () {
        sorting_grid()
            ->assertViewHas(
                'toggleSortAction',
                fn (Closure $action) => $action(new Column('name', 'Name')) === "toggleSort('name')",
            );
    });
});

describe('applyOrderBy', function () {
    it('orders a query builder by each sort in turn', function () {
        $sql = null;

        sorting_grid(
            fn () => $this->defaultSorts(['age' => 'asc', 'name' => 'desc']),
            function () use (&$sql) {
                $sql = $this->applyOrderBy(DB::table('people'))->toSql();

                return [];
            },
        );

        expect($sql)->toContain('order by "age" asc, "name" desc');
    });

    it('does not order by sorts that have been switched off', function () {
        $sql = null;

        sorting_grid(
            // @mago-expect lint:prefer-first-class-callable
            fn () => $this->multiSort(),
            function () use (&$sql) {
                $sql = $this->applyOrderBy(DB::table('people'))->toSql();

                return [];
            },
        )
            ->call('toggleSort', 'name')
            ->call('toggleSort', 'name')
            ->call('toggleSort', 'name');

        expect($sql)->not->toContain('order by');
    });
});

describe('sortable() overrides', function () {
    it('orders by the given column instead of the field', function () {
        $sql = null;

        sorting_grid(
            fn () => $this->column('full_name', 'Full name')->sortable('people.name'),
            function () use (&$sql) {
                $sql = $this->applyOrderBy(DB::table('people'))->toSql();

                return [];
            },
        )->call('toggleSort', 'full_name');

        expect($sql)->toContain('order by "people"."name" asc');
    });

    it('hands the query and direction to a closure', function () {
        $sql = null;

        sorting_grid(
            fn () => $this
                ->column('team', 'Team')
                ->sortable(fn ($query, string $dir) => $query->orderByRaw("lower(team) {$dir}")),
            function () use (&$sql) {
                $sql = $this->applyOrderBy(DB::table('people'))->toSql();

                return [];
            },
        )
            ->call('toggleSort', 'team')
            ->call('toggleSort', 'team');

        expect($sql)->toContain('order by lower(team) desc');
    });

    it('still validates against the column field', function () {
        sorting_grid(fn () => $this->column('full_name', 'Full name')->sortable('people.name'))
            ->call(
                'toggleSort',
                'people.name',
            )
            ->assertHasErrors('field');
    });
});

describe('applySortBy', function () {
    dataset('collections', [
        // @mago-expect lint:prefer-first-class-callable
        'dtos' => [fn () => People::collection()],
        'arrays' => [fn () => collect(People::arrays())],
    ]);

    it('leaves the order alone when there are no sorts', function (Closure $source) {
        $sorted = null;

        sorting_grid(dataset: function () use (&$sorted, $source) {
            return $sorted = $this->applySortBy($source());
        });

        expect($sorted->pluck('name')->values()->all())->toBe([
            'Alice Archer',
            'Bob Baker',
            'Carol Chen',
            'Dave Dunn',
            'Erin Estes',
        ]);
    })->with('collections');

    it('sorts ascending', function (Closure $source) {
        $sorted = null;

        sorting_grid(
            fn () => $this->defaultSort('age'),
            function () use (&$sorted, $source) {
                return $sorted = $this->applySortBy($source());
            },
        );

        expect($sorted->pluck('name')->values()->all())->toBe([
            'Bob Baker',
            'Dave Dunn',
            'Alice Archer',
            'Carol Chen',
            'Erin Estes',
        ]);
    })->with('collections');

    it('sorts descending', function (Closure $source) {
        $sorted = null;

        sorting_grid(
            fn () => $this->defaultSort('name', desc: true),
            function () use (&$sorted, $source) {
                return $sorted = $this->applySortBy($source());
            },
        );

        expect($sorted->pluck('name')->values()->all())->toBe([
            'Erin Estes',
            'Dave Dunn',
            'Carol Chen',
            'Bob Baker',
            'Alice Archer',
        ]);
    })->with('collections');

    it('sorts by several columns', function (Closure $source) {
        $sorted = null;

        sorting_grid(
            fn () => $this->defaultSorts(['age' => 'asc', 'name' => 'desc']),
            function () use (&$sorted, $source) {
                return $sorted = $this->applySortBy($source());
            },
        );

        expect($sorted->pluck('name')->values()->all())->toBe([
            'Dave Dunn',
            'Bob Baker',
            'Alice Archer',
            'Carol Chen',
            'Erin Estes',
        ]);
    })->with('collections');

    it('sorts by a nested field', function (Closure $source) {
        $sorted = null;

        sorting_grid(
            fn () => $this->defaultSort('address.city'),
            function () use (&$sorted, $source) {
                return $sorted = $this->applySortBy($source());
            },
        );

        expect($sorted->pluck('name')->values()->all())->toBe([
            'Carol Chen',
            'Alice Archer',
            'Dave Dunn',
            'Erin Estes',
            'Bob Baker',
        ]);
    })->with('collections');

    it('re-sorts when the sort is toggled', function (Closure $source) {
        $sorted = null;

        sorting_grid(
            dataset: function () use (&$sorted, $source) {
                return $sorted = $this->applySortBy($source());
            },
        )
            ->call('toggleSort', 'name')
            ->call('toggleSort', 'name');

        expect($sorted->pluck('name')->values()->all())->toBe([
            'Erin Estes',
            'Dave Dunn',
            'Carol Chen',
            'Bob Baker',
            'Alice Archer',
        ]);
    })->with('collections');

    it('renders rows in sorted order', function () {
        sorting_grid(
            fn () => $this->defaultSort('name', desc: true),
            fn () => $this->applySortBy(People::collection()),
        )->assertSeeInOrder(['Erin Estes', 'Dave Dunn', 'Carol Chen', 'Bob Baker', 'Alice Archer']);
    });
});

describe('sortKey()', function () {
    dataset('sort key collections', [
        // @mago-expect lint:prefer-first-class-callable
        'dtos' => [fn () => People::collection()],
        'arrays' => [fn () => collect(People::arrays())],
    ]);

    it('sorts by the value returned from the key', function (Closure $source) {
        expect(sort_with_keys(['country' => 'asc'], $source())->pluck('name')->values()->all())->toBe([
            'Bob Baker',
            'Carol Chen',
            'Erin Estes',
            'Alice Archer',
            'Dave Dunn',
        ]);
    })->with('sort key collections');

    it('sorts by the key descending, keeping ties stable', function (Closure $source) {
        expect(sort_with_keys(['country' => 'desc'], $source())->pluck('name')->values()->all())->toBe([
            'Alice Archer',
            'Dave Dunn',
            'Erin Estes',
            'Carol Chen',
            'Bob Baker',
        ]);
    })->with('sort key collections');

    it('combines a key with plain fields across several columns', function (Closure $source) {
        expect(sort_with_keys(['country' => 'asc', 'age' => 'asc'], $source())->pluck('name')->values()->all())
            ->toBe(['Bob Baker', 'Carol Chen', 'Erin Estes', 'Dave Dunn', 'Alice Archer']);
    })->with('sort key collections');

    it('applies mixed directions across several columns', function (Closure $source) {
        expect(sort_with_keys(['country' => 'desc', 'age' => 'asc'], $source())->pluck('name')->values()->all())
            ->toBe(['Dave Dunn', 'Alice Archer', 'Erin Estes', 'Carol Chen', 'Bob Baker']);
    })->with('sort key collections');

    it('preserves the original collection keys', function (Closure $source) {
        expect(sort_with_keys(['country' => 'asc'], $source())->keys()->all())->toBe([1, 2, 4, 0, 3]);
    })->with('sort key collections');

    describe('case sensitivity', function () {
        $fruit = static fn () => collect([
            ['id' => 1, 'fruit' => 'cherry'],
            ['id' => 2, 'fruit' => 'Banana'],
            ['id' => 3, 'fruit' => 'apple'],
        ]);

        it('is case-sensitive by default', function () use ($fruit) {
            $sorted = sort_with_keys(
                ['fruit' => 'asc'],
                $fruit(),
                fn () => $this->column('fruit', 'Fruit')->sortKey(fn ($row) => $row['fruit']),
            );

            expect($sorted->pluck('fruit')->values()->all())->toBe(['Banana', 'apple', 'cherry']);
        });

        it('can compare a key case-insensitively', function () use ($fruit) {
            $sorted = sort_with_keys(
                ['fruit' => 'asc'],
                $fruit(),
                fn () => $this->column('fruit', 'Fruit')->sortKey(fn ($row) => $row['fruit'], caseInsensitive: true),
            );

            expect($sorted->pluck('fruit')->values()->all())->toBe(['apple', 'Banana', 'cherry']);
        });

        it('can compare the field case-insensitively without a key', function () use ($fruit) {
            $sorted = sort_with_keys(
                ['fruit' => 'desc'],
                $fruit(),
                fn () => $this->column('fruit', 'Fruit')->sortKey(caseInsensitive: true),
            );

            expect($sorted->pluck('fruit')->values()->all())->toBe(['cherry', 'Banana', 'apple']);
        });

        it('handles multibyte strings', function () {
            $sorted = sort_with_keys(
                ['fruit' => 'asc'],
                collect([['id' => 1, 'fruit' => 'Éclair'], ['id' => 2, 'fruit' => 'éa']]),
                fn () => $this->column('fruit', 'Fruit')->sortKey(caseInsensitive: true),
            );

            expect($sorted->pluck('fruit')->values()->all())->toBe(['éa', 'Éclair']);
        });

        it('leaves non-string keys untouched', function () {
            $sorted = sort_with_keys(
                ['n' => 'asc'],
                collect([['id' => 1, 'n' => 10], ['id' => 2, 'n' => 2], ['id' => 3, 'n' => null]]),
                fn () => $this->column('n', 'N')->sortKey(caseInsensitive: true),
            );

            expect($sorted->pluck('n')->values()->all())->toBe([null, 2, 10]);
        });
    });

    describe('value comparison', function () {
        it('compares backed enums by their value', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => 'High'], ['id' => 2, 'v' => 'Low'], ['id' => 3, 'v' => 'Medium']],
                fn ($row) => match ($row['v']) {
                    'Low' => Priority::Low,
                    'Medium' => Priority::Medium,
                    'High' => Priority::High,
                },
            );

            // alphabetical would be High, Low, Medium
            expect($ids)->toBe([2, 3, 1]);
        });

        it('compares backed enums descending', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => 1], ['id' => 2, 'v' => 3], ['id' => 3, 'v' => 2]],
                fn ($row) => Priority::from($row['v']),
                dir: 'desc',
            );

            expect($ids)->toBe([2, 3, 1]);
        });

        it('compares dates chronologically', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => '01/12/2025'], ['id' => 2, 'v' => '15/01/2026'], ['id' => 3, 'v' => '02/06/2024']],
                fn ($row) => DateTimeImmutable::createFromFormat('d/m/Y', $row['v']),
            );

            // as strings this would be 1, 3, 2
            expect($ids)->toBe([3, 1, 2]);
        });

        it('compares mutable and immutable dates together', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => '2026-03-01'], ['id' => 2, 'v' => '2025-03-01']],
                fn ($row) => $row['id'] === 1 ? new DateTime($row['v']) : new DateTimeImmutable($row['v']),
            );

            expect($ids)->toBe([2, 1]);
        });

        it('compares ints and floats numerically', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => 2.5], ['id' => 2, 'v' => 10], ['id' => 3, 'v' => 1]],
                fn ($row) => $row['v'],
            );

            expect($ids)->toBe([3, 1, 2]);
        });

        it('compares numeric strings numerically', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => '10'], ['id' => 2, 'v' => '9']],
                fn ($row) => $row['v'],
            );

            expect($ids)->toBe([2, 1]);
        });

        it('compares booleans with false first', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => 'yes'], ['id' => 2, 'v' => 'no']],
                fn ($row) => $row['v'] === 'yes',
            );

            expect($ids)->toBe([2, 1]);
        });

        it('compares mixed numbers and strings as strings', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => 'abc'], ['id' => 2, 'v' => '9'], ['id' => 3, 'v' => 10]],
                fn ($row) => $row['v'],
            );

            // strcmp('10', '9') < 0, unlike 10 <=> '9'
            expect($ids)->toBe([3, 2, 1]);
        });

        it('compares Stringable objects as strings', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => 'cherry'], ['id' => 2, 'v' => 'Banana'], ['id' => 3, 'v' => 'apple']],
                fn ($row) => Str::of($row['v']),
            );

            expect($ids)->toBe([2, 3, 1]);
        });

        it('lowercases Stringable objects when case-insensitive', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => 'cherry'], ['id' => 2, 'v' => 'Banana'], ['id' => 3, 'v' => 'apple']],
                fn ($row) => Str::of($row['v']),
                caseInsensitive: true,
            );

            expect($ids)->toBe([3, 2, 1]);
        });

        it('sorts nulls first ascending and last descending', function () {
            $rows = [['id' => 1, 'v' => 'b'], ['id' => 2, 'v' => null], ['id' => 3, 'v' => 'a']];

            expect(sorted_ids($rows, fn ($row) => $row['v']))
                ->toBe([2, 3, 1])
                ->and(sorted_ids($rows, fn ($row) => $row['v'], dir: 'desc'))
                ->toBe([1, 3, 2]);
        });

        it('treats incomparable values as equal, keeping their order', function () {
            $ids = sorted_ids(
                [['id' => 1, 'v' => 2], ['id' => 2, 'v' => null], ['id' => 3, 'v' => 1]],
                fn ($row) => $row['v'] === null ? null : [$row['v']],
            );

            // arrays can't be compared, so 1 and 3 keep their original order
            expect($ids)->toBe([2, 1, 3]);
        });
    });
});
