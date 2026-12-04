<?php

declare(strict_types=1);

use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Tests\Support\ActionsGrid;
use Piranha\Grid\Tests\Support\CustomActionsGrid;
use Piranha\Grid\Tests\Support\GridHarness;
use Piranha\Grid\Tests\Support\People;
use Piranha\Grid\Tests\Support\Person;
use Piranha\Grid\Tests\Support\StaticState;

/**
 * @param class-string<GridHarness> $grid
 * @param Closure(): void $configure
 */
function actions_grid(string $grid, Closure $configure): Testable
{
    return grid(
        $grid,
        configure: function () use ($configure) {
            $this->tableName = 'people';
            $this->column('name', 'Name');

            $configure->call($this);
        },
        // @mago-expect lint:prefer-first-class-callable
        dataset: fn () => People::dtos(),
    );
}

describe('actions column', function () {
    it('is a column that renders even when it has no value', function () {
        $column = null;

        actions_grid(ActionsGrid::class, function () use (&$column) {
            $column = $this->actionsColumn();
        });

        expect($column->name)
            ->toBe('__actions')
            ->and($column->type)
            ->toBe('actions')
            ->and($column->renderEmpty)
            ->toBeTrue()
            ->and($column->renderClass())
            ->toBe('actions');
    });

    it('has a default label that uses the actions label view', function () {
        $column = null;

        actions_grid(ActionsGrid::class, function () use (&$column) {
            $column = $this->actionsColumn();
        });

        expect($column->label->text)
            ->toBe('Actions')
            ->and($column->label->renderClass())
            ->toBe('actions w-px')
            ->and($column->label->getViewPath())
            ->toBe('piranha-grid.theme::labels.actions');
    });

    it('accepts a custom label', function () {
        $column = null;

        actions_grid(ActionsGrid::class, function () use (&$column) {
            $column = $this->actionsColumn($this->label('Manage'));
        });

        expect($column->label->text)
            ->toBe('Manage')
            ->and($column->label->getViewPath())
            ->toBe('piranha-grid.theme::labels.text');
    });

    it('has the actions column type registered at boot', function () {
        expect(new Column('x', 'X', 'actions')->getViewPath())
            ->toBe('piranha-grid.theme::columns.actions');
    });

    it('does not register anything when the column is added', function () {
        $before = StaticState::snapshot();

        // @mago-expect lint:prefer-first-class-callable
        actions_grid(ActionsGrid::class, fn () => $this->actionsColumn());

        expect(StaticState::snapshot())->toBe($before);
    });

    it('renders the label in the header', function () {
        // @mago-expect lint:prefer-first-class-callable
        actions_grid(ActionsGrid::class, fn () => $this->actionsColumn())->assertSee('Actions');
    });
});

describe('rendering', function () {
    it('renders a component for each row', function () {
        $grid = actions_grid(ActionsGrid::class, function () {
            $this->actionsColumn();
            $this->actionsComponent('grid-tests::actions');
        });

        foreach (People::dtos() as $person) {
            $grid->assertSee("Actions for {$person->name} in __actions");
        }
    });

    it('shares the grid view data with the component', function () {
        actions_grid(ActionsGrid::class, function () {
            $this->actionsColumn();
            $this->actionsComponent('grid-tests::actions');
        })->assertSee('table=people');
    });

    it('adds data for the component', function () {
        actions_grid(ActionsGrid::class, function () {
            $this->actionsColumn();
            $this->actionsComponent(
                'grid-tests::actions',
                fn (Person $row, Column $column) => ['extra' => $row->name . '!'],
            );
        })
            ->assertSee('extra=Alice Archer!')
            ->assertSee('extra=Erin Estes!');
    });

    it('cannot override the grid view data', function () {
        actions_grid(ActionsGrid::class, function () {
            $this->actionsColumn();
            $this->actionsComponent('grid-tests::actions', fn () => ['tableName' => 'override']);
        })
            ->assertSee('table=people')
            ->assertDontSee('table=override');
    });

    it('renders through a renderActions method', function () {
        // @mago-expect lint:prefer-first-class-callable
        actions_grid(CustomActionsGrid::class, fn () => $this->actionsColumn())
            ->assertSee('custom actions for Alice Archer')
            ->assertSee('custom actions for Erin Estes');
    });

    it('prefers a component to a renderActions method', function () {
        actions_grid(CustomActionsGrid::class, function () {
            $this->actionsColumn();
            $this->actionsComponent('grid-tests::actions');
        })
            ->assertSee('Actions for Alice Archer')
            ->assertDontSee('custom actions for');
    });

    it('renders nothing without a component or a method', function () {
        // @mago-expect lint:prefer-first-class-callable
        actions_grid(ActionsGrid::class, fn () => $this->actionsColumn())
            ->assertSee('Alice Archer')
            ->assertDontSee('Actions for');
    });
});

describe('component', function () {
    it('knows whether a component has been set', function () {
        $before = null;
        $after = null;

        actions_grid(ActionsGrid::class, function () use (&$before, &$after) {
            $before = $this->hasActionsComponent();
            $this->actionsComponent('grid-tests::actions');
            $after = $this->hasActionsComponent();
        });

        expect($before)->toBeFalse()->and($after)->toBeTrue();
    });

    it('returns the grid so calls can be chained', function () {
        $returned = null;
        $self = null;

        actions_grid(ActionsGrid::class, function () use (&$returned, &$self) {
            $self = $this;
            $returned = $this->actionsComponent('grid-tests::actions');
        });

        expect($returned)->toBe($self);
    });
});
