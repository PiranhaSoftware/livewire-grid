<?php

declare(strict_types=1);

use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Tests\Fixtures\Collision\HasToolbar as CollidingHasToolbar;
use Piranha\Grid\Tests\Support\BareGrid;
use Piranha\Grid\Tests\Support\FullGrid;
use Piranha\Grid\Tests\Support\ToolbarGrid;

describe('concerns', function () {
    it('knows the concerns a grid uses', function (string $concern, bool $expected) {
        $grid = grid(FullGrid::class, fn () => $this->column('name', 'Name'));

        expect(view_value($grid, key: 'hasConcern')($concern))->toBe($expected);
    })->with([
        'toolbar' => ['toolbar', true],
        'actions' => ['actions', true],
        'search' => ['search', true],
        'filtering' => ['filtering', true],
        'pages' => ['pages', true],
        'labels' => ['labels', true],
        'themeable' => ['themeable', true],
        'advanced filtering' => ['advanced-filtering', false],
        'unknown' => ['nope', false],
    ]);

    it('does not pick up concerns from other grids loaded in the same process', function () {
        // loads the traits of a grid that uses many concerns
        grid(FullGrid::class, fn () => $this->column('name', 'Name'));

        $grid = grid(BareGrid::class, fn () => $this->column('name', 'Name'));
        $hasConcern = view_value($grid, key: 'hasConcern');

        expect($hasConcern('toolbar'))
            ->toBeFalse()
            ->and($hasConcern('search'))
            ->toBeFalse()
            ->and($hasConcern('filtering'))
            ->toBeFalse();
    });

    it('lists each concern once, even when another trait shares its name', function () {
        // loaded, but not used by any grid
        expect(trait_exists(CollidingHasToolbar::class))->toBeTrue();

        $grid = grid(ToolbarGrid::class, fn () => $this->column('name', 'Name'));

        $concerns = new ReflectionProperty(Component::class, '_concerns')->getValue($grid->instance());

        expect(array_count_values($concerns)['toolbar'])->toBe(1);
    });
});

describe('provided view data', function () {
    it('provides the helpers of each concern the grid uses', function () {
        grid(FullGrid::class, fn () => $this->column('name', 'Name'))
            ->assertViewHas('renderTheme')
            ->assertViewHas('renderToolbar')
            ->assertViewHas('renderActions')
            ->assertViewHas('sortDir')
            ->assertViewHas('filterValueKey');
    });
});
