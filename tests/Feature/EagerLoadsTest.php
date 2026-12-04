<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Piranha\Grid\Tests\Support\FilteringGrid;
use Piranha\Grid\Tests\Support\Record;
use Piranha\Grid\Tests\Support\RecordRole;

/**
 * @param Closure(): mixed $base
 * @param Closure(): void $configure
 *
 * @return list<string>
 */
function eager_loads(Closure $base, Closure $configure): array
{
    $loads = [];

    grid(
        FilteringGrid::class,
        configure: $configure,
        dataset: function () use (&$loads, $base) {
            $query = $this->applyEagerLoads($base());

            $loads = $query instanceof Illuminate\Database\Eloquent\Builder ? array_keys($query->getEagerLoads()) : [];

            return [];
        },
    );

    return $loads;
}

/**
 * @param Closure(): mixed $row
 */
function column_value(Closure $row, string $field): mixed
{
    $value = null;

    grid(
        FilteringGrid::class,
        configure: function () {},
        dataset: function () use (&$value, $row, $field) {
            $value = $this->getColumnValue($row(), $field);

            return [];
        },
    );

    return $value;
}

describe('getColumnValue()', function () {
    it('returns a list for a to-many relation', function () {
        $value = column_value(
            fn () => Record::make(['name' => 'x'])->setRelation('roles', collect([
                new RecordRole(['name' => 'admin']),
                new RecordRole(['name' => 'editor']),
            ])),
            field: 'roles.name',
        );

        expect($value)->toBe(['admin', 'editor']);
    });

    it('returns an empty list when the relation is empty', function () {
        $value = column_value(fn () => Record::make()->setRelation('roles', collect()), field: 'roles.name');

        expect($value)->toBeEmpty();
    });

    it('still reads plain nested values', function () {
        expect(column_value(fn () => ['meta' => ['city' => 'Paris']], field: 'meta.city'))->toBe('Paris');
    });

    it('returns null for a missing path', function () {
        expect(column_value(fn () => ['meta' => []], field: 'meta.city'))->toBeNull();
    });
});

describe('applyEagerLoads()', function () {
    it('loads the relation behind a dotted field', function () {
        $loads = eager_loads(
            // @mago-expect lint:prefer-first-class-callable
            fn () => Record::query(),
            function () {
                $this->column('name', 'Name');
                $this->column('roles.name', 'Roles');
            },
        );

        expect($loads)->toBe(['roles']);
    });

    it('loads each relation once', function () {
        $loads = eager_loads(
            // @mago-expect lint:prefer-first-class-callable
            fn () => Record::query(),
            function () {
                $this->column('roles.name', 'Roles');
                $this->column('roles.id', 'Role IDs');
            },
        );

        expect($loads)->toBe(['roles']);
    });

    it('ignores dotted fields that are not relations', function () {
        $loads = eager_loads(
            // @mago-expect lint:prefer-first-class-callable
            fn () => Record::query(),
            function () {
                $this->column('meta.city', 'City');
                $this->column('records.name', 'Name');
            },
        );

        expect($loads)->toBeEmpty();
    });

    it('leaves query builders alone', function () {
        $loads = eager_loads(fn () => DB::table('people'), function () {
            $this->column('roles.name', 'Roles');
        });

        expect($loads)->toBeEmpty();
    });
});
