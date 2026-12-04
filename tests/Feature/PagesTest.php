<?php

declare(strict_types=1);

use Illuminate\Pagination\CursorPaginator;
use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Tests\Support\AdvancedFilteringGrid;
use Piranha\Grid\Tests\Support\BareGrid;
use Piranha\Grid\Tests\Support\FilteringGrid;
use Piranha\Grid\Tests\Support\People;
use Piranha\Grid\Tests\Support\SearchGrid;

describe('detecting pages', function () {
    it('knows when there are pages', function (Closure $source, bool $expected) {
        $grid = grid(BareGrid::class, fn () => $this->column('name', 'Name'), $source);

        expect(view_value($grid, key: 'hasPages'))->toBe($expected);
    })->with([
        // @mago-expect lint:prefer-first-class-callable
        'array' => [fn () => People::dtos(), false],
        // @mago-expect lint:prefer-first-class-callable
        'collection' => [fn () => People::collection(), false],
        'length aware, one page' => [fn () => People::lengthAware(10), false],
        'length aware, first page' => [fn () => People::lengthAware(2, 1), true],
        'length aware, last page' => [fn () => People::lengthAware(2, 3), true],
        'simple, one page' => [fn () => People::simple(10), false],
        'simple, first page' => [fn () => People::simple(2, 1), true],
        'simple, last page' => [fn () => People::simple(2, 3), true],
    ]);

    it('rejects cursor paginators', function () {
        grid(
            BareGrid::class,
            fn () => $this->column('name', 'Name'),
            fn () => new CursorPaginator(People::dtos(), 2),
        );
    })->throws(Exception::class, 'Cursor paginators are not supported');
});

function paged_grid(): Testable
{
    return grid(
        BareGrid::class,
        configure: fn () => $this->column('name', 'Name'),
        dataset: fn () => People::lengthAware(2, $this->getPage()),
    );
}

describe('navigation', function () {
    it('starts on the first page', function () {
        paged_grid()
            ->assertSet('paginators.page', 1)
            ->assertSee('Alice Archer')
            ->assertSee('Bob Baker')
            ->assertDontSee('Carol Chen');
    });

    it('moves to the next page', function () {
        paged_grid()
            ->call('nextPage')
            ->assertSet('paginators.page', 2)
            ->assertSee('Carol Chen')
            ->assertSee('Dave Dunn')
            ->assertDontSee('Alice Archer');
    });

    it('moves back to the previous page', function () {
        paged_grid()
            ->call('nextPage')
            ->call('previousPage')
            ->assertSet('paginators.page', 1)
            ->assertSee('Alice Archer');
    });

    it('goes to a page', function () {
        paged_grid()
            ->call('gotoPage', 3)
            ->assertSee('Erin Estes')
            ->assertDontSee('Dave Dunn');
    });
});

describe('rendering', function () {
    it('renders the pagination controls when there are pages', function () {
        grid(
            BareGrid::class,
            configure: fn () => $this->column('name', 'Name'),
            dataset: fn () => People::lengthAware(2, 1),
        )->assertSeeHtml('nextPage');
    });

    it('renders no pagination controls without pages', function (Closure $source) {
        grid(BareGrid::class, fn () => $this->column('name', 'Name'), $source)
            ->assertDontSeeHtml('nextPage')
            ->assertDontSeeHtml('previousPage');
    })->with([
        // @mago-expect lint:prefer-first-class-callable
        'array' => [fn () => People::dtos()],
        'one page' => [fn () => People::lengthAware(10)],
    ]);

    it('renders the rows of a simple paginator', function () {
        grid(
            BareGrid::class,
            configure: fn () => $this->column('name', 'Name'),
            dataset: fn () => People::simple(2, 1),
        )
            ->assertSee('Alice Archer')
            ->assertSee('Bob Baker')
            ->assertDontSee('Carol Chen')
            ->assertSeeHtml('nextPage');
    });
});

describe('resetting to the first page', function () {
    it('resets when searching', function () {
        grid(SearchGrid::class, fn () => $this->column('name', 'Name'))
            ->call('setPage', 3)
            ->call('search')
            ->assertSet('paginators.page', 1);
    });

    it('resets when the query changes', function () {
        grid(SearchGrid::class, fn () => $this->column('name', 'Name'))
            ->call('setPage', 3)
            ->set('query', 'alice')
            ->assertSet('paginators.page', 1);
    });

    it('resets when a filter changes', function () {
        grid(FilteringGrid::class, fn () => $this->column('name', 'Name')->filter('Name'))
            ->call('setPage', 3)
            ->set('filters.name.value', 'alice')
            ->assertSet('paginators.page', 1);
    });

    it('resets when the filters are reset', function () {
        grid(FilteringGrid::class, fn () => $this->column('name', 'Name')->filter('Name'))
            ->set('filters.name.value', 'alice')
            ->call('setPage', 3)
            ->call('resetFilters')
            ->assertSet('paginators.page', 1);
    });

    it('resets when an advanced filter changes', function () {
        grid(AdvancedFilteringGrid::class, fn () => $this->column('name', 'Name')->filter('Name'))
            ->call('addFilter', 'name')
            ->call('setPage', 3)
            ->set('filters.name.0.value', 'alice')
            ->assertSet('paginators.page', 1);
    });

    it('resets when an advanced filter is removed', function () {
        grid(AdvancedFilteringGrid::class, fn () => $this->column('name', 'Name')->filter('Name'))
            ->call('addFilter', 'name')
            ->call('setPage', 3)
            ->call('removeFilter', 'name', 0)
            ->assertSet('paginators.page', 1);
    });

    it('resets when an advanced filter mode changes', function () {
        grid(AdvancedFilteringGrid::class, fn () => $this->column('name', 'Name')->filter('Name'))
            ->call('setPage', 3)
            ->set('modes.name', 'or')
            ->assertSet('paginators.page', 1);
    });
});
