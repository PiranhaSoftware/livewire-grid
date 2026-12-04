<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\View\ViewException;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Label;
use Piranha\Grid\Tests\Support\BareGrid;
use Piranha\Grid\Tests\Support\People;
use Piranha\Grid\Tests\Support\Person;
use Piranha\Grid\Tests\Support\Record;

function resolve_column(mixed $row, Column $column): mixed
{
    $transform = view_value(grid(BareGrid::class, fn () => null), key: 'transformColumn');

    return $transform($row, $column);
}

function resolve_field(mixed $row, string $field): mixed
{
    return resolve_column($row, new Column('value', 'Value')->field($field));
}

describe('value extraction', function () {
    it('reads properties from DTOs', function () {
        expect(resolve_field(People::dtos()[0], field: 'name'))->toBe('Alice Archer');
    });

    it('reads nested properties from DTOs', function () {
        expect(resolve_field(People::dtos()[0], field: 'address.city'))->toBe('London');
    });

    it('reads keys from arrays', function () {
        expect(resolve_field(People::arrays()[0], field: 'name'))->toBe('Alice Archer');
    });

    it('reads nested keys from arrays', function () {
        expect(resolve_field(People::arrays()[0], field: 'address.city'))->toBe('London');
    });

    it('reads keys from ArrayAccess objects', function () {
        $row = new ArrayObject(People::arrays()[0]);

        expect(resolve_field($row, field: 'name'))
            ->toBe('Alice Archer')
            ->and(resolve_field($row, field: 'address.city'))
            ->toBe('London');
    });

    it('reads keys from collections', function () {
        expect(resolve_field(collect(People::arrays()[0]), field: 'name'))->toBe('Alice Archer');
    });

    it('reads nested keys from collections', function () {
        expect(resolve_field(collect(People::arrays()[0]), field: 'address.city'))->toBe('London');
    });

    it('reads attributes from Eloquent models', function () {
        expect(resolve_field(new Record(['name' => 'Alice']), field: 'name'))->toBe('Alice');
    });

    it('reads loaded relations from Eloquent models', function () {
        $row = new Record(['name' => 'Alice'])
            ->setRelation('address', new Record(['city' => 'London']));

        expect(resolve_field($row, field: 'address.city'))->toBe('London');
    });

    it('cannot read hidden attributes from Eloquent models', function () {
        // @mago-expect lint:no-literal-password
        expect(resolve_field(new Record(['secret' => 's3cret']), field: 'secret'))->toBeNull();
    });

    it('returns null for fields that do not exist', function (mixed $row) {
        expect(resolve_field($row, field: 'nope'))
            ->toBeNull()
            ->and(resolve_field($row, field: 'address.nope'))
            ->toBeNull();
    })->with([
        'dto' => fn () => People::dtos()[0],
        'array' => fn () => People::arrays()[0],
        'model' => fn () => new Record(['name' => 'Alice']),
    ]);

    it('rejects rows that are neither arrays nor objects', function () {
        resolve_field('a string', field: 'name');
    })->throws(UnexpectedValueException::class, 'Rows must be objects or arrays.');

    it('uses the field rather than the name', function () {
        $column = new Column('fullName', 'Name')->field('name');

        expect(resolve_column(People::dtos()[0], $column))->toBe('Alice Archer');
    });
});

describe('transform', function () {
    it('transforms the value', function () {
        $column = new Column('name', 'Name')->transform(fn (string $value) => strtoupper($value));

        expect(resolve_column(People::dtos()[0], $column))->toBe('ALICE ARCHER');
    });

    it('passes the value, row and column to the callback', function () {
        $row = People::dtos()[0];
        $received = [];

        $column = new Column('name', 'Name')->transform(function ($value, $row, $column) use (&$received) {
            $received = [$value, $row, $column];

            return $value;
        });

        resolve_column($row, $column);

        expect($received)->toBe(['Alice Archer', $row, $column]);
    });

    it('can build a value from the whole row', function () {
        $column = new Column('summary', 'Summary')
            ->transform(fn ($value, Person $row) => "{$row->name} ({$row->age})");

        expect(resolve_column(People::dtos()[0], $column))->toBe('Alice Archer (34)');
    });

    it('calls the callback even when the field does not exist', function () {
        $column = new Column('computed', 'Computed')
            ->transform(fn ($value, $row) => $row->age * 2);

        expect(resolve_column(People::dtos()[0], $column))->toBe(68);
    });
});

describe('shouldRender', function () {
    it('only treats null and empty strings as empty', function (mixed $value, bool $expected) {
        $shouldRender = view_value(grid(BareGrid::class, fn () => null), key: 'shouldRenderColumn');

        expect($shouldRender($value, [], new Column('x', 'X')))->toBe($expected);
    })->with([
        'null' => [null, false],
        'empty string' => ['', false],
        'text' => ['text', true],
        'zero' => [0, true],
        'zero string' => ['0', true],
        'false' => [false, true],
        'empty array' => [[], true],
    ]);

    it('renders empty values when the column asks for it', function () {
        $shouldRender = view_value(grid(BareGrid::class, fn () => null), key: 'shouldRenderColumn');

        expect($shouldRender(null, [], new Column('x', 'X')->renderEmpty()))
            ->toBeTrue()
            ->and($shouldRender('', [], new Column('x', 'X')->renderEmpty()))
            ->toBeTrue();
    });

    it('has a placeholder for values that are not rendered', function () {
        expect(view_value(grid(BareGrid::class, fn () => null), key: 'noValue'))->toBe('-');
    });
});

describe('column registry', function () {
    it('registers columns in the order they are defined', function () {
        $grid = grid(BareGrid::class, function () {
            $this->column('name', 'Name');
            $this->column('email', 'Email');
            $this->column('age', 'Age');
        });

        $columns = view_value($grid, key: 'columns');

        expect($columns)
            ->toBeInstanceOf(Collection::class)
            ->and($columns->keys()->all())
            ->toBe(['name', 'email', 'age'])
            ->and($columns->first())
            ->toBeInstanceOf(Column::class);
    });

    it('returns the column so it can be configured', function () {
        $column = null;

        grid(BareGrid::class, function () use (&$column) {
            $column = $this->column('name', 'Name', 'text')->sortable();
        });

        expect($column)->toBeInstanceOf(Column::class)->and($column->sortable)->toBeTrue();
    });

    it('replaces a column that is defined twice', function () {
        $grid = grid(BareGrid::class, function () {
            $this->column('name', 'First');
            $this->column('name', 'Second');
        });

        $columns = view_value($grid, key: 'columns');

        expect($columns)->toHaveCount(1)->and($columns->get('name')->label->text)->toBe('Second');
    });

    it('rejects unknown column types', function () {
        grid(BareGrid::class, fn () => $this->column('name', 'Name', 'nope'));
    })->throws(ViewException::class, "Column type 'nope' is not recognized.");

    it('generates a column key from the table name', function () {
        $grid = grid(BareGrid::class, function () {
            $this->tableName = 'people';
        });

        $columnKey = view_value($grid, key: 'columnKey');

        expect($columnKey(new Column('name', 'Name')))->toBe('people-name');
    });
});

describe('labels', function () {
    it('creates text labels', function () {
        $label = null;

        grid(BareGrid::class, function () use (&$label) {
            $label = $this->label('Name');
        });

        expect($label)
            ->toBeInstanceOf(Label::class)
            ->and($label->text)
            ->toBe('Name')
            ->and($label->type)
            ->toBe('text');
    });

    it('renders column labels in the header', function () {
        grid(
            BareGrid::class,
            configure: function () {
                $this->column('name', 'Full name');
                $this->column('email', $this->label('Email address'));
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )
            ->assertSee('Full name')
            ->assertSee('Email address');
    });
});

describe('rendering', function () {
    it('renders values from DTOs, including nested fields', function () {
        grid(
            BareGrid::class,
            configure: function () {
                $this->column('name', 'Name');
                $this->column('city', 'City')->field('address.city');
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )
            ->assertSee('Alice Archer')
            ->assertSee('Madrid');
    });

    it('renders values from arrays', function () {
        grid(
            BareGrid::class,
            configure: function () {
                $this->column('name', 'Name');
                $this->column('city', 'City')->field('address.city');
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::arrays(),
        )
            ->assertSee('Alice Archer')
            ->assertSee('Madrid');
    });

    it('renders transformed values', function () {
        grid(
            BareGrid::class,
            configure: function () {
                $this->column('name', 'Name')->transform(fn (string $name) => strtoupper($name));
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )
            ->assertSee('ALICE ARCHER')
            ->assertDontSee('Alice Archer');
    });

    it('renders every column for every row', function () {
        $grid = grid(
            BareGrid::class,
            configure: function () {
                $this->column('name', 'Name');
                $this->column('email', 'Email');
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        );

        foreach (People::dtos() as $person) {
            $grid->assertSee($person->name)->assertSee($person->email);
        }
    });
});
