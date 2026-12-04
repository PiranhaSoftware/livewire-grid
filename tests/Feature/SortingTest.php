<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Tests\Support\People;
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
