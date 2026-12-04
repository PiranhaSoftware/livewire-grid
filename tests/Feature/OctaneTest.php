<?php

declare(strict_types=1);

use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Tests\Support\FullGrid;
use Piranha\Grid\Tests\Support\People;
use Piranha\Grid\Tests\Support\StaticState;

function busy_grid(): Testable
{
    return grid(
        FullGrid::class,
        configure: function () {
            $this->tableName = 'busy';

            $this->column('name', 'Name')->sortable()->filter('Name');
            $this->column('age', 'Age')->sortable();
            $this->actionsColumn();

            $this->defaultFilter('name', 'Alice');
            $this->defaultSorts(['name' => 'desc', 'age' => 'asc']);
            $this->minSearchChars(1);
            $this->rowKey('email');
            $this->noRecordsMessage('Busy and empty');
        },
        // @mago-expect lint:prefer-first-class-callable
        dataset: fn () => People::dtos(),
    );
}

function quiet_grid(): Testable
{
    return grid(
        FullGrid::class,
        configure: function () {
            $this->column('city', 'City')->field('address.city');
        },
        // @mago-expect lint:prefer-first-class-callable
        dataset: fn () => People::dtos(),
    );
}

describe('grids on the same worker', function () {
    it('do not inherit columns from a previous grid', function () {
        busy_grid();

        expect(view_value(quiet_grid(), key: 'columns')->keys()->all())->toBe(['city']);
    });

    it('do not inherit default filters or sorts', function () {
        busy_grid();

        quiet_grid()
            ->assertSet('filters', [])
            ->assertSet('sorts', []);
    });

    it('do not inherit row keys, search length or messages', function () {
        busy_grid();

        $grid = quiet_grid();

        expect(view_value($grid, key: 'rowKey')(People::dtos()[0]))
            ->not->toContain('@')->and(view_value($grid, key: 'noRecordsMessage'))
            ->not->toBe('Busy and empty');
    });

    it('do not inherit the table name', function () {
        busy_grid();

        expect(view_value(quiet_grid(), key: 'tableName'))->not->toBe('busy');
    });

    it('do not inherit actions or toolbar configuration', function () {
        busy_grid();

        $grid = quiet_grid();

        expect(view_value($grid, key: 'columns')->has('__actions'))->toBeFalse();
    });
});

describe('static state', function () {
    it('is unchanged by rendering a grid', function () {
        $before = StaticState::snapshot();

        busy_grid();

        expect(StaticState::snapshot())->toBe($before);
    });

    it('is unchanged by interacting with a grid', function () {
        $grid = busy_grid();
        $before = StaticState::snapshot();

        $grid
            ->call('toggleSort', 'age')
            ->set('filters.name.value', 'Bob')
            ->set('query', 'abc')
            ->call('resetFilters')
            ->call('$refresh');

        expect(StaticState::snapshot())->toBe($before);
    });

    it('is unchanged by rendering several grids', function () {
        $before = StaticState::snapshot();

        busy_grid();
        quiet_grid();
        busy_grid();

        expect(StaticState::snapshot())->toBe($before);
    });
});

describe('a single grid across requests', function () {
    it('keeps its configuration without accumulating columns', function () {
        $grid = busy_grid();

        $grid->call('$refresh')->call('$refresh')->call('$refresh');

        expect(view_value($grid, key: 'columns')->keys()->all())->toBe(['name', 'age', '__actions']);
    });

    it('keeps the client state it was given', function () {
        $grid = busy_grid()->call('toggleSort', 'age');

        $grid->call('$refresh');

        expect($grid->get('sorts'))->toBe(['name' => 'desc', 'age' => 'desc']);
    });
});
