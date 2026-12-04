<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Piranha\Grid\Contracts\GridArrayable;
use Piranha\Grid\Tests\Support\FilteringGrid;

/**
 * @param Closure(): mixed $row
 */
function grid_array_value(Closure $row, string $field): mixed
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

describe('GridArrayable', function () {
    it('reads a plain object through toGridArray()', function () {
        $row = fn () => new class implements GridArrayable {
            public string $name = 'property';

            public function toGridArray(): array
            {
                return ['name' => 'grid', 'meta' => ['city' => 'Paris']];
            }
        };

        expect(grid_array_value($row, field: 'name'))
            ->toBe('grid')
            ->and(grid_array_value($row, field: 'meta.city'))
            ->toBe('Paris');
    });

    it('only exposes what toGridArray() returns', function () {
        $row = fn () => new class implements GridArrayable {
            // @mago-expect lint:no-literal-password
            public string $secret = 'hidden';

            public function toGridArray(): array
            {
                return ['name' => 'grid'];
            }
        };

        expect(grid_array_value($row, field: 'secret'))->toBeNull();
    });

    it('is preferred over toArray() on models', function () {
        $row = fn () => new class(['name' => 'model']) extends Model implements GridArrayable {
            protected $guarded = [];

            public function toGridArray(): array
            {
                return ['name' => 'grid', 'computed' => 42];
            }
        };

        expect(grid_array_value($row, field: 'name'))
            ->toBe('grid')
            ->and(grid_array_value($row, field: 'computed'))
            ->toBe(42);
    });

    it('plucks through lists in the returned array', function () {
        $row = fn () => new class implements GridArrayable {
            public function toGridArray(): array
            {
                return ['roles' => [['name' => 'admin'], ['name' => 'editor']]];
            }
        };

        expect(grid_array_value($row, field: 'roles.name'))->toBe(['admin', 'editor']);
    });

    it('leaves other objects on property access', function () {
        $row = fn () => (object) ['name' => 'property'];

        expect(grid_array_value($row, field: 'name'))->toBe('property');
    });
});
