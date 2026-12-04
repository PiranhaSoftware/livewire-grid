<?php

declare(strict_types=1);

use Piranha\Grid\Tests\Support\AdvancedToolbarGrid;
use Piranha\Grid\Tests\Support\BareGrid;
use Piranha\Grid\Tests\Support\CustomToolbarGrid;
use Piranha\Grid\Tests\Support\FullGrid;
use Piranha\Grid\Tests\Support\People;
use Piranha\Grid\Tests\Support\ToolbarGrid;

describe('default toolbar', function () {
    it('renders the toolbar of the current theme', function (string $theme, string $marker) {
        use_theme($theme);

        grid(
            ToolbarGrid::class,
            configure: fn () => $this->column('name', 'Name'),
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )->assertSeeHtml($marker);
    })->with([
        'semantic' => ['semantic', 'pg-toolbar'],
        'daisyui' => ['daisyui', 'mb-4 flex items-center'],
    ]);

    it('still renders when there are no rows', function () {
        use_theme('semantic');

        grid(ToolbarGrid::class, fn () => $this->column('name', 'Name'))
            ->assertSee('Nothing to see here.');
    });

    it('includes the search form and the filter toggle when those are used', function () {
        use_theme('semantic');

        grid(
            FullGrid::class,
            configure: fn () => $this->column('name', 'Name')->filter('Name'),
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )
            ->assertSeeHtml('pg-search')
            ->assertSeeHtml('pg-filtering__toggle-filters');
    });

    it('leaves out the search form and the filter toggle when they are not used', function () {
        use_theme('semantic');

        grid(
            ToolbarGrid::class,
            configure: fn () => $this->column('name', 'Name'),
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )
            ->assertSeeHtml('pg-toolbar')
            ->assertDontSeeHtml('pg-search-form')
            ->assertDontSeeHtml('pg-toggle-filters-button');
    });

    it('includes a reset button when filtering is used', function (string $grid) {
        use_theme('semantic');

        grid(
            $grid,
            configure: fn () => $this->column('name', 'Name')->filter('Name'),
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )->assertSeeHtml('pg-filtering__reset-filters');
    })->with([
        'simple' => [FullGrid::class],
        'advanced' => [AdvancedToolbarGrid::class],
    ]);

    it('leaves out the reset button when filtering is not used', function () {
        use_theme('semantic');

        grid(
            ToolbarGrid::class,
            configure: fn () => $this->column('name', 'Name'),
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )->assertDontSeeHtml('pg-filtering__reset-filters');
    });

    it('is not rendered by grids without a toolbar', function () {
        use_theme('semantic');

        grid(
            BareGrid::class,
            configure: fn () => $this->column('name', 'Name'),
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )->assertDontSeeHtml('pg-toolbar');
    });
});

describe('filter row visibility', function () {
    // without a toolbar there is no toggle, so the filters are always shown
    it('shows the filters by default only when there is no toolbar', function () {
        $columns = fn () => $this->column('name', 'Name');

        // @mago-expect lint:prefer-first-class-callable
        grid(BareGrid::class, $columns, fn () => People::dtos())
            ->assertSeeHtml('showFilters: true');

        // @mago-expect lint:prefer-first-class-callable
        grid(ToolbarGrid::class, $columns, fn () => People::dtos())
            ->assertSeeHtml('showFilters: false');
    });
});

describe('custom toolbar', function () {
    it('renders a component', function () {
        grid(
            ToolbarGrid::class,
            configure: function () {
                $this->tableName = 'people';
                $this->column('name', 'Name');
                $this->toolbarComponent('grid-tests::toolbar');
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )->assertSee('Custom toolbar extra=none table=people');
    });

    it('adds data for the component', function () {
        grid(
            ToolbarGrid::class,
            configure: function () {
                $this->column('name', 'Name');
                $this->toolbarComponent('grid-tests::toolbar', fn () => ['extra' => 'hello']);
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )->assertSee('extra=hello');
    });

    it('cannot override the grid view data', function () {
        grid(
            ToolbarGrid::class,
            configure: function () {
                $this->tableName = 'people';
                $this->column('name', 'Name');
                $this->toolbarComponent('grid-tests::toolbar', fn () => ['tableName' => 'override']);
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )
            ->assertSee('table=people')
            ->assertDontSee('table=override');
    });

    it('renders through a renderToolbar method', function () {
        grid(
            CustomToolbarGrid::class,
            configure: fn () => $this->column('name', 'Name'),
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )->assertSee('custom toolbar method');
    });

    it('prefers a component to a renderToolbar method', function () {
        grid(
            CustomToolbarGrid::class,
            configure: function () {
                $this->column('name', 'Name');
                $this->toolbarComponent('grid-tests::toolbar');
            },
            // @mago-expect lint:prefer-first-class-callable
            dataset: fn () => People::dtos(),
        )
            ->assertSee('Custom toolbar')
            ->assertDontSee('custom toolbar method');
    });

    it('knows whether a component has been set', function () {
        $before = null;
        $after = null;

        grid(ToolbarGrid::class, function () use (&$before, &$after) {
            $before = $this->hasToolbarComponent();
            $this->toolbarComponent('grid-tests::toolbar');
            $after = $this->hasToolbarComponent();
        });

        expect($before)->toBeFalse()->and($after)->toBeTrue();
    });
});
