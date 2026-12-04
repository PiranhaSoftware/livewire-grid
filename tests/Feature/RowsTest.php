<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Tests\Support\BareGrid;
use Piranha\Grid\Tests\Support\People;
use Piranha\Grid\Tests\Support\Record;
use Piranha\Grid\Tests\Support\UuidRecord;

/**
 * @param (Closure(): void)|null $configure
 */
function row_key_for(mixed $row, ?Column $column = null, ?Closure $configure = null): string
{
    $rowKey = view_value(
        grid(BareGrid::class, function () use ($configure) {
            $this->tableName = 'people';

            if ($configure !== null) {
                $configure->call($this);
            }
        }),
        key: 'rowKey',
    );

    return $rowKey($row, $column);
}

describe('row keys', function () {
    it('uses the id of DTOs', function () {
        expect(row_key_for(People::dtos()[1]))->toBe('people-2');
    });

    it('uses the id of arrays', function () {
        expect(row_key_for(People::arrays()[1]))->toBe('people-2');
    });

    it('uses the key of Eloquent models', function () {
        expect(row_key_for(new Record(['id' => 7])))->toBe('people-7');
    });

    it('respects the primary key of Eloquent models', function () {
        expect(row_key_for(new UuidRecord(['uuid' => 'abc-123'])))->toBe('people-abc-123');
    });

    it('can use another property for DTOs', function () {
        $key = row_key_for(People::dtos()[1], configure: fn () => $this->rowKey('email'));

        expect($key)->toBe('people-bob@example.com');
    });

    it('can use another key for arrays', function () {
        $key = row_key_for(People::arrays()[1], configure: fn () => $this->rowKey('email'));

        expect($key)->toBe('people-bob@example.com');
    });

    it('can use another attribute for Eloquent models', function () {
        $key = row_key_for(new Record(['id' => 1, 'sku' => 'S-1']), configure: fn () => $this->rowKey('sku'));

        expect($key)->toBe('people-S-1');
    });

    it('includes the column name when a column is given', function () {
        expect(row_key_for(People::dtos()[0], new Column('name', 'Name')))->toBe('people-name-1');
    });

    it('rejects rows that are neither arrays nor objects', function () {
        row_key_for('a string');
    })->throws(UnexpectedValueException::class, 'Rows must be objects or arrays.');

    it('rejects arrays without the key', function () {
        row_key_for(['name' => 'Alice']);
    })->throws(UnexpectedValueException::class, "'id' is missing");

    it('rejects objects without the key', function () {
        row_key_for(new stdClass());
    })->throws(UnexpectedValueException::class, "'id' is missing");

    it('names the configured key when it is missing', function () {
        row_key_for(People::arrays()[0], configure: fn () => $this->rowKey('nope'));
    })->throws(UnexpectedValueException::class, "'nope' is missing");

    it('gives every row a unique key', function () {
        $keys = array_map(fn ($row) => row_key_for($row), People::dtos());

        expect($keys)->toHaveCount(5)->and(array_unique($keys))->toHaveCount(5);
    });
});

describe('table name', function () {
    it('defaults to a uuid', function () {
        $name = view_value(grid(BareGrid::class, fn () => null), key: 'tableName');

        expect(Str::isUuid($name))->toBeTrue();
    });

    it('is unique for each grid', function () {
        $first = view_value(grid(BareGrid::class, fn () => null), key: 'tableName');
        $second = view_value(grid(BareGrid::class, fn () => null), key: 'tableName');

        expect($first)->not->toBe($second);
    });

    it('stays the same across requests', function () {
        $grid = grid(BareGrid::class, fn () => null);
        $name = view_value($grid, key: 'tableName');

        $grid->call('$refresh');

        expect(view_value($grid, key: 'tableName'))->toBe($name);
    });

    it('can be set by the grid', function () {
        $grid = grid(BareGrid::class, function () {
            $this->tableName = 'people';
        });

        expect(view_value($grid, key: 'tableName'))->toBe('people');
    });

    it('cannot be changed by the client', function () {
        grid(BareGrid::class, fn () => null)->set('tableName', 'hacked');
    })->throws(CannotUpdateLockedPropertyException::class);
});
