<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;
use Piranha\Grid\Models\Filter;
use Piranha\Grid\Tests\Support\AdvancedFilteringGrid;
use Piranha\Grid\Tests\Support\BareFilter;
use Piranha\Grid\Tests\Support\FilteringGrid;
use Piranha\Grid\Tests\Support\GridHarness;
use Piranha\Grid\Tests\Support\ParityFilter;
use Piranha\Grid\Tests\Support\People;

dataset('filterable rows', [
    // @mago-expect lint:prefer-first-class-callable
    'dtos' => [fn () => People::collection()],
    'arrays' => [fn () => collect(People::arrays())],
]);

/**
 * @param class-string<GridHarness> $grid
 * @param Closure(): Collection<array-key, mixed> $source
 * @param Closure(Testable): mixed $arrange
 * @param (Closure(): void)|null $extra
 *
 * @return list<string>
 */
function filtered_names(string $grid, Closure $source, Closure $arrange, ?Closure $extra = null): array
{
    $result = null;

    $testable = grid(
        $grid,
        configure: function () use ($extra) {
            $this->column('name', 'Name')->filter('Name');
            $this->column('age', 'Age')->filter('Age');
            $this->column('city', 'City')->field('address.city')->filter('City');

            if ($extra !== null) {
                $extra->call($this);
            }
        },
        dataset: function () use (&$result, $source) {
            return $result = $this->applyFilters($source());
        },
    );

    $arrange($testable);

    return $result->pluck('name')->values()->all();
}

function simple_names(Closure $source, Closure $arrange, ?Closure $extra = null): array
{
    return filtered_names(FilteringGrid::class, $source, $arrange, $extra);
}

function advanced_names(Closure $source, Closure $arrange, ?Closure $extra = null): array
{
    return filtered_names(AdvancedFilteringGrid::class, $source, $arrange, $extra);
}

function with_row(Testable $grid, string $field, int $i, string $operator, string $value): Testable
{
    $key = str_replace(search: '.', replace: '__dot__', subject: $field);

    return $grid
        ->call('addFilter', $field)
        ->set("filters.{$key}.{$i}.operator", $operator)
        ->set("filters.{$key}.{$i}.value", $value);
}

function everyone(): array
{
    return ['Alice Archer', 'Bob Baker', 'Carol Chen', 'Dave Dunn', 'Erin Estes'];
}

describe('simple mode', function () {
    it('returns every row when there are no filters', function (Closure $source) {
        expect(simple_names($source, fn (Testable $grid) => $grid))->toBe(everyone());
    })->with('filterable rows');

    it('contains', function (Closure $source) {
        $names = simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'ar'));

        expect($names)->toBe(['Alice Archer', 'Carol Chen']);
    })->with('filterable rows');

    it('ignores case', function (Closure $source) {
        $names = simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'ALICE'));

        expect($names)->toBe(['Alice Archer']);
    })->with('filterable rows');

    it('equals', function (Closure $source) {
        $extra = fn () => $this->column('name', 'Name')->filter('Name')->defaultOperator('equals');

        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'bob baker'), $extra))
            ->toBe(['Bob Baker'])
            ->and(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'Bob'), $extra))
            ->toBeEmpty();
    })->with('filterable rows');

    it('starts with', function (Closure $source) {
        $extra = fn () => $this->column('name', 'Name')->filter('Name')->defaultOperator('starts_with');

        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'dave'), $extra))
            ->toBe(['Dave Dunn'])
            ->and(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'Dunn'), $extra))
            ->toBeEmpty();
    })->with('filterable rows');

    it('ends with', function (Closure $source) {
        $extra = fn () => $this->column('name', 'Name')->filter('Name')->defaultOperator('ends_with');

        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'estes'), $extra))
            ->toBe(['Erin Estes']);
    })->with('filterable rows');

    it('matches numbers', function (Closure $source) {
        $equals = fn () => $this->column('age', 'Age')->filter('Age')->defaultOperator('equals');

        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.age.value', '28'), $equals))
            ->toBe(['Bob Baker', 'Dave Dunn'])
            ->and(simple_names($source, fn (Testable $grid) => $grid->set('filters.age.value', '4')))
            ->toBe(['Alice Archer', 'Carol Chen']);
    })->with('filterable rows');

    it('filters on nested fields', function (Closure $source) {
        $names = simple_names($source, fn (Testable $grid) => $grid->set('filters.address__dot__city.value', 'lon'));

        expect($names)->toBe(['Alice Archer', 'Dave Dunn']);
    })->with('filterable rows');

    it('requires every filter to match', function (Closure $source) {
        $names = simple_names(
            $source,
            fn (Testable $grid) => $grid
                ->set('filters.address__dot__city.value', 'London')
                ->set('filters.name.value', 'Dave'),
        );

        expect($names)->toBe(['Dave Dunn']);
    })->with('filterable rows');

    it('can match nothing', function (Closure $source) {
        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'zzz')))->toBeEmpty();
    })->with('filterable rows');

    it('treats "0" as a value, not as empty', function (Closure $source) {
        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.age.value', '0')))->toBeEmpty();
    })->with('filterable rows');

    it('never matches null or missing values', function () {
        $rows = fn () => collect([
            ['id' => 1, 'name' => 'A', 'nickname' => null],
            ['id' => 2, 'name' => 'B', 'nickname' => 'bee'],
            ['id' => 3, 'name' => 'C'],
        ]);

        $names = simple_names(
            $rows,
            fn (Testable $grid) => $grid->set('filters.nickname.value', 'e'),
            fn () => $this->column('nickname', 'Nickname')->filter('Nickname'),
        );

        expect($names)->toBe(['B']);
    });

    it('rejects operators it cannot apply', function () {
        simple_names(
            // @mago-expect lint:prefer-first-class-callable
            fn () => People::collection(),
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator('regex', 'Regex')
                ->defaultOperator('regex'),
        );
    })->throws(OperatorNotSupportedException::class, "Operator 'regex' is not supported");

    it('renders only the matching rows', function () {
        grid(
            FilteringGrid::class,
            configure: fn () => $this->column('name', 'Name')->filter('Name'),
            dataset: fn () => $this->applyFilters(People::collection()),
        )
            ->set('filters.name.value', 'Alice')
            ->assertSee('Alice Archer')
            ->assertDontSee('Bob Baker')
            ->set('filters.name.value', 'zzz')
            ->assertSee('Your query returned no results.');
    });
});

describe('advanced mode', function () {
    it('returns every row when there are no filters', function (Closure $source) {
        expect(advanced_names($source, fn (Testable $grid) => $grid))->toBe(everyone());
    })->with('filterable rows');

    it('ignores rows that have no value', function (Closure $source) {
        $names = advanced_names(
            $source,
            fn (Testable $grid) => with_row(
                $grid,
                field: 'name',
                i: 0,
                operator: 'contains',
                value: 'dave',
            )->call('addFilter', 'name'),
        );

        expect($names)->toBe(['Dave Dunn']);
    })->with('filterable rows');

    it('applies a single row', function (Closure $source) {
        $names = advanced_names($source, fn (Testable $grid) => with_row(
            $grid,
            field: 'name',
            i: 0,
            operator: 'starts_with',
            value: 'carol',
        ));

        expect($names)->toBe(['Carol Chen']);
    })->with('filterable rows');

    it('requires every row to match in "and" mode', function (Closure $source) {
        $names = advanced_names($source, function (Testable $grid) {
            with_row($grid, field: 'name', i: 0, operator: 'contains', value: 'e');
            with_row($grid, field: 'name', i: 1, operator: 'contains', value: 'n');
        });

        expect($names)->toBe(['Carol Chen', 'Dave Dunn', 'Erin Estes']);
    })->with('filterable rows');

    it('requires any row to match in "or" mode', function (Closure $source) {
        $names = advanced_names($source, function (Testable $grid) {
            $grid->set('modes.name', 'or');
            with_row($grid, field: 'name', i: 0, operator: 'equals', value: 'Alice Archer');
            with_row($grid, field: 'name', i: 1, operator: 'equals', value: 'Erin Estes');
        });

        expect($names)->toBe(['Alice Archer', 'Erin Estes']);
    })->with('filterable rows');

    it('ignores the mode when a column has a single row', function (Closure $source) {
        $names = advanced_names($source, function (Testable $grid) {
            $grid->set('modes.name', 'or');
            with_row($grid, field: 'name', i: 0, operator: 'contains', value: 'dave');
        });

        expect($names)->toBe(['Dave Dunn']);
    })->with('filterable rows');

    it('requires every column to match', function (Closure $source) {
        $names = advanced_names($source, function (Testable $grid) {
            $grid->set('modes.name', 'or');
            with_row($grid, field: 'name', i: 0, operator: 'equals', value: 'Alice Archer');
            with_row($grid, field: 'name', i: 1, operator: 'equals', value: 'Dave Dunn');
            with_row($grid, field: 'name', i: 2, operator: 'equals', value: 'Erin Estes');
            with_row($grid, field: 'address.city', i: 0, operator: 'equals', value: 'London');
        });

        expect($names)->toBe(['Alice Archer', 'Dave Dunn']);
    })->with('filterable rows');

    it('filters on nested fields', function (Closure $source) {
        $names = advanced_names($source, fn (Testable $grid) => with_row(
            $grid,
            field: 'address.city',
            i: 0,
            operator: 'contains',
            value: 'on',
        ));

        expect($names)->toBe(['Alice Archer', 'Dave Dunn']);
    })->with('filterable rows');

    it('treats "0" as a value, not as empty', function (Closure $source) {
        $names = advanced_names($source, fn (Testable $grid) => with_row(
            $grid,
            field: 'age',
            i: 0,
            operator: 'contains',
            value: '0',
        ));

        expect($names)->toBeEmpty();
    })->with('filterable rows');

    it('exposes the filters that have a value', function () {
        $captured = null;

        $grid = grid(
            AdvancedFilteringGrid::class,
            configure: function () {
                $this->column('name', 'Name')->filter('Name');
                $this->column('age', 'Age')->filter('Age');
                $this->column('city', 'City')->field('address.city')->filter('City');
            },
            dataset: function () use (&$captured) {
                $captured = ['filters' => $this->getFilters(), 'has' => $this->hasFilters()];

                return People::dtos();
            },
        );

        expect($captured)->toBe(['filters' => [], 'has' => false]);

        $grid->set('modes.name', 'or');
        with_row($grid, field: 'name', i: 0, operator: 'equals', value: 'Alice Archer');
        with_row($grid, field: 'name', i: 1, operator: 'equals', value: 'Erin Estes');
        with_row($grid, field: 'address.city', i: 0, operator: 'contains', value: 'on');
        $grid->call('addFilter', 'age'); // no value, so left out

        expect($captured)->toBe([
            'filters' => [
                'name' => [
                    'mode' => 'or',
                    'rows' => [
                        ['operator' => 'equals', 'value' => 'Alice Archer'],
                        ['operator' => 'equals', 'value' => 'Erin Estes'],
                    ],
                ],
                'address.city' => [
                    'mode' => 'and',
                    'rows' => [['operator' => 'contains', 'value' => 'on']],
                ],
            ],
            'has' => true,
        ]);
    });

    it('renders only the matching rows', function () {
        $grid = grid(
            AdvancedFilteringGrid::class,
            configure: fn () => $this->column('name', 'Name')->filter('Name'),
            dataset: fn () => $this->applyFilters(People::collection()),
        );

        with_row($grid, field: 'name', i: 0, operator: 'contains', value: 'Alice')
            ->assertSee('Alice Archer')
            ->assertDontSee('Bob Baker');
    });
});

describe('number filter', function () {
    it('filters between two bounds in simple mode', function (Closure $source) {
        $extra = fn () => $this->column('age', 'Age')->filter('Age', 'number');

        $names = simple_names(
            $source,
            function (Testable $grid) {
                $grid->set('filters.age.value.min', '28')->set('filters.age.value.max', '28');
            },
            $extra,
        );

        expect($names)->toBe(['Bob Baker', 'Dave Dunn']);
    })->with('filterable rows');

    it('filters with an open bound in simple mode', function (Closure $source) {
        $extra = fn () => $this->column('age', 'Age')->filter('Age', 'number');

        $names = simple_names($source, fn (Testable $grid) => $grid->set('filters.age.value.min', '28'), $extra);

        expect($names)->not->toBeEmpty()->and($names)->toContain('Bob Baker', 'Dave Dunn');
    })->with('filterable rows');

    it('filters between two bounds in advanced mode', function (Closure $source) {
        $extra = fn () => $this->column('age', 'Age')->filter('Age', 'number');

        $names = advanced_names(
            $source,
            function (Testable $grid) {
                $grid
                    ->call('addFilter', 'age')
                    ->set('filters.age.0.value.min', '28')
                    ->set('filters.age.0.value.max', '28');
            },
            $extra,
        );

        expect($names)->toBe(['Bob Baker', 'Dave Dunn']);
    })->with('filterable rows');

    it('combines a min row and a max row in advanced mode', function (Closure $source) {
        $extra = fn () => $this->column('age', 'Age')->filter('Age', 'number');

        $names = advanced_names(
            $source,
            function (Testable $grid) {
                $grid
                    ->call('addFilter', 'age')
                    ->set('filters.age.0.operator', 'min')
                    ->set('filters.age.0.value.min', '28')
                    ->call('addFilter', 'age')
                    ->set('filters.age.1.operator', 'max')
                    ->set('filters.age.1.value.max', '28');
            },
            $extra,
        );

        expect($names)->toBe(['Bob Baker', 'Dave Dunn']);
    })->with('filterable rows');
});

describe('boolean filter', function () {
    function boolean_rows(): Closure
    {
        return fn () => collect([
            ['id' => 1, 'name' => 'A', 'active' => true],
            ['id' => 2, 'name' => 'B', 'active' => false],
            ['id' => 3, 'name' => 'C', 'active' => 1],
            ['id' => 4, 'name' => 'D', 'active' => 0],
            ['id' => 5, 'name' => 'E', 'active' => null],
            ['id' => 6, 'name' => 'F', 'active' => 'yes'],
        ]);
    }

    it('keeps rows that are true in simple mode', function () {
        $extra = fn () => $this->column('active', 'Active')->filter('Active', 'boolean');

        $names = simple_names(boolean_rows(), fn (Testable $grid) => $grid->set('filters.active.value', '1'), $extra);

        expect($names)->toBe(['A', 'C', 'F']);
    });

    it('keeps rows that are false in simple mode, but not null ones', function () {
        $extra = fn () => $this->column('active', 'Active')->filter('Active', 'boolean');

        $names = simple_names(boolean_rows(), fn (Testable $grid) => $grid->set('filters.active.value', '0'), $extra);

        expect($names)->toBe(['B', 'D']);
    });

    it('keeps every row when set to any', function () {
        $extra = fn () => $this->column('active', 'Active')->filter('Active', 'boolean');

        $names = simple_names(boolean_rows(), fn (Testable $grid) => $grid->set('filters.active.value', ''), $extra);

        expect($names)->toHaveCount(6);
    });

    it('filters in advanced mode', function () {
        $extra = fn () => $this->column('active', 'Active')->filter('Active', 'boolean');

        $names = advanced_names(
            boolean_rows(),
            fn (Testable $grid) => $grid
                ->call('addFilter', 'active')
                ->set('filters.active.0.value', '0'),
            $extra,
        );

        expect($names)->toBe(['B', 'D']);
    });
});

describe('custom filter types', function () {
    it('can filter in-memory data without any change to the package', function () {
        Filter::addType('parity', ParityFilter::class);

        $rows = fn () => collect([
            ['id' => 1, 'name' => 'One', 'n' => 1],
            ['id' => 2, 'name' => 'Two', 'n' => 2],
            ['id' => 3, 'name' => 'Three', 'n' => 3],
            ['id' => 4, 'name' => 'Four', 'n' => 4],
        ]);

        $extra = fn () => $this->column('n', 'N')->filter('N', 'parity');

        expect(simple_names($rows, fn (Testable $grid) => $grid->set('filters.n.value', 'even'), $extra))
            ->toBe(['Two', 'Four'])
            ->and(simple_names($rows, fn (Testable $grid) => $grid->set('filters.n.value', 'odd'), $extra))
            ->toBe(['One', 'Three'])
            ->and(simple_names($rows, fn (Testable $grid) => $grid->set('filters.n.value', 'nope'), $extra))
            ->toBe(['One', 'Two', 'Three', 'Four']);
    });

    it('rejects types that cannot filter in-memory data', function () {
        Filter::addType('bare', BareFilter::class);

        simple_names(
            // @mago-expect lint:prefer-first-class-callable
            fn () => People::collection(),
            fn (Testable $grid) => $grid->set('filters.code.value', 'x'),
            fn () => $this->column('code', 'Code')->filter('Code', 'bare')->operator('is', 'Is'),
        );
    })->throws(Exception::class, 'must implement');
});

describe('operator handlers', function () {
    it('handles a custom default operator', function (Closure $source) {
        $extra = fn () => $this
            ->column('name', 'Name')
            ->filter('Name')
            ->operator(
                'initial',
                'Starts with initial',
                static fn (mixed $subject, string $field, mixed $value): bool => str_starts_with(
                    mb_strtolower((string) $subject),
                    mb_strtolower((string) $value),
                ),
            )
            ->defaultOperator('initial');

        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'b'), $extra))->toBe([
            'Bob Baker',
        ]);
    })->with('filterable rows');

    it('overrides a built-in operator and keeps its label', function (Closure $source) {
        $filter = null;

        $extra = function () use (&$filter) {
            $filter = $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator('contains', 'Has', static fn (mixed $subject): bool => $subject === 'Dave Dunn');
        };

        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'zzz'), $extra))
            ->toBe(['Dave Dunn'])
            ->and($filter->operators['contains'])
            ->toBe('Has');
    })->with('filterable rows');

    it('leaves other operators on the built-in handler', function (Closure $source) {
        $extra = fn () => $this
            ->column('name', 'Name')
            ->filter('Name')
            ->operator('contains', 'Has', static fn (): bool => false)
            ->defaultOperator('equals');

        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'bob baker'), $extra))
            ->toBe(['Bob Baker']);
    })->with('filterable rows');

    it('passes the cell value, field and expected value', function (Closure $source) {
        $seen = [];

        $extra = function () use (&$seen) {
            $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator('contains', 'Has', function (mixed $subject, string $field, mixed $value) use (
                    &$seen,
                ): bool {
                    $seen[] = [$subject, $field, $value];

                    return true;
                });
        };

        simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'x'), $extra);

        expect($seen)
            ->not
            ->toBeEmpty()
            ->and($seen[0])
            ->toBe(['Alice Archer', 'name', 'x']);
    })->with('filterable rows');

    it('works in advanced mode, once per row', function (Closure $source) {
        $extra = fn () => $this
            ->column('name', 'Name')
            ->filter('Name')
            ->operator(
                'initial',
                'Initial',
                static fn (mixed $subject, string $field, mixed $value): bool => str_starts_with(
                    mb_strtolower((string) $subject),
                    mb_strtolower((string) $value),
                ),
            )
            ->defaultOperator('initial');

        $names = advanced_names(
            $source,
            fn (Testable $grid) => $grid
                ->set('modes.name', 'or')
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'b')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'd'),
            $extra,
        );

        expect($names)->toBe(['Bob Baker', 'Dave Dunn']);
    })->with('filterable rows');

    it('lets a type that cannot filter in-memory data do so', function (Closure $source) {
        Filter::addType('bare', BareFilter::class);

        $extra = fn () => $this
            ->column('name', 'Name')
            ->filter('Name', 'bare')
            ->operator(
                'is',
                'Is',
                static fn (mixed $subject, string $field, mixed $value): bool => $subject === $value,
            );

        expect(simple_names($source, fn (Testable $grid) => $grid->set('filters.name.value', 'Bob Baker'), $extra))
            ->toBe(['Bob Baker']);
    })->with('filterable rows');
});
