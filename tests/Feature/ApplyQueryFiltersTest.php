<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Filters\BooleanFilter;
use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;
use Piranha\Grid\Filters\NumberFilter;
use Piranha\Grid\Filters\SelectFilter;
use Piranha\Grid\Filters\TextFilter;
use Piranha\Grid\Models\Filter;
use Piranha\Grid\Tests\Support\AdvancedFilteringGrid;
use Piranha\Grid\Tests\Support\BareFilter;
use Piranha\Grid\Tests\Support\FilteringGrid;
use Piranha\Grid\Tests\Support\GridHarness;
use Piranha\Grid\Tests\Support\ParityFilter;
use Piranha\Grid\Tests\Support\Record;

/**
 * @param class-string<GridHarness> $grid
 * @param Closure(Testable): mixed $arrange
 * @param (Closure(): void)|null $extra
 * @param (Closure(): mixed)|null $base
 *
 * @return array{sql: string, bindings: array<array-key, mixed>}
 */
function filter_query(string $grid, Closure $arrange, ?Closure $extra = null, ?Closure $base = null): array
{
    $result = ['sql' => '', 'bindings' => []];

    $testable = grid(
        $grid,
        configure: function () use ($extra) {
            $this->column('name', 'Name')->filter('Name');
            $this->column('age', 'Age')->filter('Age', 'number');
            $this->column('active', 'Active')->filter('Active', 'boolean');
            $this->column('status', 'Status')->filter('Status', 'select');

            if ($extra !== null) {
                $extra->call($this);
            }
        },
        dataset: function () use (&$result, $base) {
            $query = $this->applyQueryFilters($base !== null ? $base() : DB::table('people'));

            $result = ['sql' => $query->toSql(), 'bindings' => $query->getBindings()];

            return [];
        },
    );

    $arrange($testable);

    return $result;
}

function simple_query(Closure $arrange, ?Closure $extra = null, ?Closure $base = null): array
{
    return filter_query(FilteringGrid::class, $arrange, $extra, $base);
}

function advanced_query(Closure $arrange, ?Closure $extra = null, ?Closure $base = null): array
{
    return filter_query(AdvancedFilteringGrid::class, $arrange, $extra, $base);
}

describe('simple mode', function () {
    it('adds nothing when there are no filters', function () {
        $query = simple_query(fn (Testable $grid) => $grid);

        expect($query['sql'])->not->toContain('where')->and($query['bindings'])->toBeEmpty();
    });

    it('applies a default filter on first render', function () {
        $query = simple_query(fn (Testable $grid) => $grid, fn () => $this->defaultFilter('name', 'ab'));

        expect($query['sql'])
            ->toContain("\"name\" like ? escape '!'")
            ->and($query['bindings'])
            ->toBe(['%ab%']);
    });

    it('filters text with each operator', function (string $operator, string $sql, string $binding) {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'ab'),
            fn () => $this->column('name', 'Name')->filter('Name')->defaultOperator($operator),
        );

        expect($query['sql'])->toContain($sql)->and($query['bindings'])->toBe([$binding]);
    })->with([
        'contains' => ['contains', "\"name\" like ? escape '!'", '%ab%'],
        'starts with' => ['starts_with', "\"name\" like ? escape '!'", 'ab%'],
        'ends with' => ['ends_with', "\"name\" like ? escape '!'", '%ab'],
        'equals' => ['equals', '"name" = ?', 'ab'],
    ]);

    it('matches like wildcards literally', function () {
        $query = simple_query(fn (Testable $grid) => $grid->set('filters.name.value', '50%_!'));

        expect($query['bindings'])->toBe(['%50!%!_!!%']);
    });

    it('filters a select by equality', function () {
        $query = simple_query(fn (Testable $grid) => $grid->set('filters.status.value', 'active'));

        expect($query['sql'])->toContain('"status" = ?')->and($query['bindings'])->toBe(['active']);
    });

    it('filters a boolean, including false', function (string $input, bool $expected) {
        $query = simple_query(fn (Testable $grid) => $grid->set('filters.active.value', $input));

        expect($query['sql'])->toContain('"active" = ?')->and($query['bindings'])->toBe([$expected]);
    })->with([
        'yes' => ['1', true],
        'no' => ['0', false],
    ]);

    it('filters a number between two bounds', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid
                ->set('filters.age.value.min', '10')
                ->set('filters.age.value.max', '20.5'),
        );

        expect($query['sql'])
            ->toContain('"age" >= ?')
            ->toContain('"age" <= ?')
            ->and($query['bindings'])
            ->toBe([10, 20.5]);
    });

    it('leaves a number bound open when it is empty', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid
                ->set('filters.age.value.min', '10')
                ->set('filters.age.value.max', ''),
        );

        expect($query['sql'])
            ->toContain('"age" >= ?')
            ->not
            ->toContain('"age" <= ?')
            ->and($query['bindings'])
            ->toBe([10]);
    });

    it('filters a number with a single operator', function (string $operator, string $input, string $sql) {
        $query = simple_query(
            fn (Testable $grid) => $grid->set("filters.age.value.{$input}", '0'),
            fn () => $this->column('age', 'Age')->filter('Age', 'number')->defaultOperator($operator),
        );

        expect($query['sql'])->toContain($sql)->and($query['bindings'])->toBe([0]);
    })->with([
        'min' => ['min', 'min', '"age" >= ?'],
        'max' => ['max', 'max', '"age" <= ?'],
    ]);

    it('requires every field to match', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid
                ->set('filters.name.value', 'a')
                ->set('filters.age.value.min', '10'),
        );

        expect($query['sql'])->toContain(') and ("age" >= ?)')->and($query['bindings'])->toBe(['%a%', 10]);
    });

    it('filters an eloquent query', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'ab'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])
            ->toContain('from "records"')
            ->toContain("\"name\" like ? escape '!'")
            ->and($query['bindings'])
            ->toBe(['%ab%']);
    });
});

describe('advanced mode', function () {
    it('adds nothing when there are no filters', function () {
        expect(advanced_query(fn (Testable $grid) => $grid)['sql'])->not->toContain('where');
    });

    it('applies a single row', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->call('addFilter', 'name')
                ->set('filters.name.0.operator', 'starts_with')
                ->set('filters.name.0.value', 'ab'),
        );

        expect($query['sql'])->toContain("\"name\" like ? escape '!'")->and($query['bindings'])->toBe(['ab%']);
    });

    it('ignores rows that have no value', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->call('addFilter', 'name')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'ab'),
        );

        expect($query['bindings'])->toBe(['%ab%']);
    });

    it('requires every row to match in "and" mode', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'a')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'b'),
        );

        expect($query['sql'])
            ->toContain("((\"name\" like ? escape '!') and (\"name\" like ? escape '!'))")
            ->and($query['bindings'])
            ->toBe(['%a%', '%b%']);
    });

    it('requires any row to match in "or" mode', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->set('modes.name', 'or')
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'a')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'b'),
        );

        expect($query['sql'])
            ->toContain("((\"name\" like ? escape '!') or (\"name\" like ? escape '!'))")
            ->and($query['bindings'])
            ->toBe(['%a%', '%b%']);
    });

    it('keeps "or" rows from leaking into other fields', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->set('modes.name', 'or')
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'a')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'b')
                ->call('addFilter', 'age')
                ->set('filters.age.0.value.min', '10'),
        );

        expect($query['sql'])
            ->toContain(
                "where ((\"name\" like ? escape '!') or (\"name\" like ? escape '!')) and (\"age\" >= ?)",
            );
    });

    it('keeps a row that adds several conditions together', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->set('modes.age', 'or')
                ->call('addFilter', 'age')
                ->set('filters.age.0.value.min', '10')
                ->set('filters.age.0.value.max', '20')
                ->call('addFilter', 'age')
                ->set('filters.age.1.operator', 'min')
                ->set('filters.age.1.value.min', '90'),
        );

        expect($query['sql'])->toContain('(("age" >= ? and "age" <= ?) or ("age" >= ?))');
    });

    it('filters an eloquent query', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'ab'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])->toContain('from "records"')->and($query['bindings'])->toBe(['%ab%']);
    });
});

describe('overriding with using()', function () {
    it('replaces how a filter is applied', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->using(function ($query, string $field, string $operator, mixed $value) {
                    $query->where('custom', '=', "{$field}:{$operator}:{$value}");
                }),
        );

        expect($query['sql'])
            ->toContain('"custom" = ?')
            ->not
            ->toContain('like')
            ->and($query['bindings'])
            ->toBe(['name:contains:x']);
    });

    it('receives the normalised value', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.age.value.min', '5'),
            fn () => $this
                ->column('age', 'Age')
                ->filter('Age', 'number')
                ->defaultOperator('min')
                ->using(
                    fn ($query, string $field, string $operator, mixed $value) => $query->where($field, '>', $value),
                ),
        );

        expect($query['sql'])->toContain('"age" > ?')->and($query['bindings'])->toBe([5]);
    });

    it('works in advanced mode, once per row', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->set('modes.name', 'or')
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'a')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'b'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->using(fn ($query, string $field, string $operator, mixed $value) => $query->where('custom', $value)),
        );

        expect($query['sql'])
            ->toContain('(("custom" = ?) or ("custom" = ?))')
            ->and($query['bindings'])
            ->toBe(['a', 'b']);
    });

    it('lets a type that cannot filter queries do so', function () {
        Filter::addType('bare', BareFilter::class);

        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.code.value', 'x'),
            fn () => $this
                ->column('code', 'Code')
                ->filter('Code', 'bare')
                ->operator('is', 'Is')
                ->using(fn ($query, string $field, string $operator, mixed $value) => $query->where($field, $value)),
        );

        expect($query['sql'])->toContain('"code" = ?')->and($query['bindings'])->toBe(['x']);
    });
});

describe('relational filters', function () {
    $multiselect = fn () => $this->column('roles.name', 'Roles')->filter('Roles', 'multiselect');

    it('implies a relation from a dotted field', function () use ($multiselect) {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.roles__dot__name.value', ['admin', 'editor']),
            $multiselect,
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])
            ->toContain('exists (select * from "record_roles" where "records"."id" = "record_roles"."record_id"')
            ->toContain('"name" in (?, ?)')
            ->and($query['bindings'])
            ->toBe(['admin', 'editor']);
    });

    it('negates through whereDoesntHave', function () use ($multiselect) {
        $query = simple_query(
            fn (Testable $grid) => $grid
                ->set('filters.roles__dot__name.operator', 'not_in')
                ->set('filters.roles__dot__name.value', ['admin']),
            $multiselect,
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])
            ->toContain('not exists (select * from "record_roles"')
            ->toContain('"name" in (?)')
            ->not
            ->toContain('not in')
            ->and($query['bindings'])
            ->toBe(['admin']);
    });

    it('uses an explicit relation and column', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.title.value', 'x'),
            fn () => $this->column('title', 'Title')->filter('Title')->throughRelation('roles', 'name'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])
            ->toContain('from "record_roles"')
            ->toContain('"name" like ?')
            ->and($query['bindings'])
            ->toBe(['%x%']);
    });

    it('does not treat a table-qualified column as a relation', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.records__dot__name.value', 'x'),
            fn () => $this->column('records.name', 'Name')->filter('Name'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])->not->toContain('exists')->toContain('"records"."name" like ?');
    });
});

describe('on()', function () {
    it('queries another column but keeps the field as the state key', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.title.value', 'x'),
            fn () => $this->column('title', 'Title')->filter('Title')->on('records.name'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])
            ->toContain('"records"."name" like ?')
            ->not
            ->toContain('"title"')
            ->and($query['bindings'])
            ->toBe(['%x%']);
    });

    it('applies a relation-prefixed column through that relation', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.title.value', 'x'),
            fn () => $this->column('title', 'Title')->filter('Title')->on('roles.name'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])
            ->toContain('from "record_roles"')
            ->toContain('"name" like ?');
    });

    it('combines with throughRelation()', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.title.value', 'x'),
            fn () => $this->column('title', 'Title')->filter('Title')->on('label')->throughRelation('roles'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])->toContain('from "record_roles"')->toContain('"label" like ?');
    });

    it('passes the column to a using() callback', function () {
        $received = null;

        simple_query(
            fn (Testable $grid) => $grid->set('filters.title.value', 'x'),
            function () use (&$received) {
                $this
                    ->column('title', 'Title')
                    ->filter('Title')
                    ->on('records.name')
                    ->using(function ($query, string $field) use (&$received) {
                        $received = $field;
                    });
            },
        );

        expect($received)->toBe('records.name');
    });
});

describe('using() with a scope', function () {
    it('calls the scope with the operator and value', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this->column('name', 'Name')->filter('Name')->using('nameIs'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );

        expect($query['sql'])->toContain('"scoped_name" like ?')->and($query['bindings'])->toBe(['x']);
    });

    it('rejects a scope that does not exist', function () {
        simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this->column('name', 'Name')->filter('Name')->using('missing'),
            // @mago-expect lint:prefer-first-class-callable
            base: fn () => Record::query(),
        );
    })->throws(InvalidArgumentException::class, "The scope 'missing' does not exist");

    it('rejects a scope on a query builder', function () {
        simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this->column('name', 'Name')->filter('Name')->using('nameIs'),
        );
    })->throws(InvalidArgumentException::class, 'can only be used on an Eloquent query');
});

describe('custom filter types', function () {
    it('can filter queries without any change to the package', function () {
        Filter::addType('parity', ParityFilter::class);

        $extra = fn () => $this->column('n', 'N')->filter('N', 'parity');

        expect(simple_query(fn (Testable $grid) => $grid->set('filters.n.value', 'even'), $extra))
            ->toMatchArray(['bindings' => [0]])
            ->and(simple_query(fn (Testable $grid) => $grid->set('filters.n.value', 'odd'), $extra))
            ->toMatchArray(['bindings' => [1]]);
    });

    it('rejects types that cannot filter queries', function () {
        Filter::addType('bare', BareFilter::class);

        simple_query(
            fn (Testable $grid) => $grid->set('filters.code.value', 'x'),
            fn () => $this->column('code', 'Code')->filter('Code', 'bare')->operator('is', 'Is'),
        );
    })->throws(Exception::class, 'must implement');
});

describe('filter types', function () {
    it('rejects operators they cannot apply', function (string $type, string $operator) {
        app($type)->apply(DB::table('people'), 'x', $operator, '1');
    })->with([
        'text' => [TextFilter::class, 'regex'],
        'select' => [SelectFilter::class, 'contains'],
        'boolean' => [BooleanFilter::class, 'contains'],
        'number' => [NumberFilter::class, 'equals'],
    ])->throws(OperatorNotSupportedException::class);

    it('match nothing when a text value is not text', function () {
        $query = DB::table('people');

        new TextFilter()->apply($query, 'name', 'contains', ['x']);

        expect($query->toSql())->toContain('1 = 0');
    });
});

describe('operator handlers', function () {
    it('handles a custom default operator', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', '^a'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator(
                    'regex',
                    'Matches',
                    static fn ($query, string $field, mixed $value) => $query->where($field, 'regexp', $value),
                )
                ->defaultOperator('regex'),
        );

        expect($query['sql'])->toContain('"name" regexp ?')->and($query['bindings'])->toBe(['^a']);
    });

    it('overrides a built-in operator', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'ab'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator(
                    'contains',
                    'Has',
                    static fn ($query, string $field, mixed $value) => $query->where($field, 'not like', "*{$value}*"),
                ),
        );

        expect($query['sql'])->toContain('"name" not like ?')->and($query['bindings'])->toBe(['*ab*']);
    });

    it('leaves other operators on the built-in handler', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'ab'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator('contains', 'Has', static fn ($query) => $query->whereRaw('1 = 0'))
                ->defaultOperator('equals'),
        );

        expect($query['sql'])->toContain('"name" = ?')->and($query['bindings'])->toBe(['ab']);
    });

    it('wins over using() for its operator only', function () {
        $using = fn ($query, string $field, string $operator, mixed $value) => $query->where('fallback', $value);

        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator('equals', 'Is', static fn ($query, string $field, mixed $value) => $query->where(
                    'custom',
                    $value,
                ))
                ->using($using),
        );

        // the default operator (contains) is still handled by using()
        expect($query['sql'])->toContain('"fallback" = ?');

        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator('equals', 'Is', static fn ($query, string $field, mixed $value) => $query->where(
                    'custom',
                    $value,
                ))
                ->defaultOperator('equals')
                ->using($using),
        );

        expect($query['sql'])->toContain('"custom" = ?')->and($query['sql'])->not->toContain('fallback');
    });

    it('receives the targeted column', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->on('people.name')
                ->operator(
                    'contains',
                    'Has',
                    static fn ($query, string $field, mixed $value) => $query->where($field, '=', $value),
                ),
        );

        expect($query['sql'])->toContain('"people"."name" = ?');
    });

    it('works in advanced mode, once per row', function () {
        $query = advanced_query(
            fn (Testable $grid) => $grid
                ->set('modes.name', 'or')
                ->call('addFilter', 'name')
                ->set('filters.name.0.value', 'a')
                ->call('addFilter', 'name')
                ->set('filters.name.1.value', 'b'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->operator(
                    'contains',
                    'Has',
                    static fn ($query, string $field, mixed $value) => $query->where('custom', $value),
                ),
        );

        expect($query['sql'])
            ->toContain('(("custom" = ?) or ("custom" = ?))')
            ->and($query['bindings'])
            ->toBe(['a', 'b']);
    });

    it('lets a type that cannot filter queries do so', function () {
        Filter::addType('bare', BareFilter::class);

        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.code.value', 'x'),
            fn () => $this
                ->column('code', 'Code')
                ->filter('Code', 'bare')
                ->operator(
                    'is',
                    'Is',
                    static fn ($query, string $field, mixed $value) => $query->where($field, $value),
                ),
        );

        expect($query['sql'])->toContain('"code" = ?')->and($query['bindings'])->toBe(['x']);
    });

    it('is used inside whereHas for relation filters', function () {
        $query = simple_query(
            fn (Testable $grid) => $grid->set('filters.name.value', 'x'),
            fn () => $this
                ->column('name', 'Name')
                ->filter('Name')
                ->throughRelation('roles', 'title')
                ->operator(
                    'contains',
                    'Has',
                    static fn ($query, string $field, mixed $value) => $query->where($field, '>=', $value),
                ),
            // @mago-expect lint:prefer-first-class-callable
            fn () => Record::query(),
        );

        expect($query['sql'])->toContain('exists')->and($query['sql'])->toContain('"title" >= ?');
    });
});
