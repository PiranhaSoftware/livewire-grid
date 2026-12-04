<?php

declare(strict_types=1);

use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Tests\Support\People;
use Piranha\Grid\Tests\Support\SearchGrid;

/**
 * @param (Closure(): void)|null $extra
 * @param array{search: string|null, has: bool}|null $state
 */
function search_grid(?Closure $extra = null, ?array &$state = null): Testable
{
    return grid(
        SearchGrid::class,
        configure: function () use ($extra) {
            $this->column('name', 'Name');

            if ($extra !== null) {
                $extra->call($this);
            }
        },
        dataset: function () use (&$state) {
            $state = ['search' => $this->getSearch(), 'has' => $this->hasSearch()];

            return People::dtos();
        },
    );
}

describe('query', function () {
    it('starts empty', function () {
        search_grid(state: $state)->assertSet('query', null);

        expect($state)->toBe(['search' => null, 'has' => false]);
    });

    it('searches once the query is long enough', function () {
        search_grid(state: $state)->set('query', 'alice');

        expect($state)->toBe(['search' => 'alice', 'has' => true]);
    });

    it('does not search for an empty query', function () {
        search_grid(state: $state)->set('query', 'alice')->set('query', '');

        expect($state)->toBe(['search' => null, 'has' => false]);
    });

    it('does not search for a query that is too short', function () {
        search_grid(state: $state)->set('query', 'al');

        expect($state)->toBe(['search' => null, 'has' => false]);
    });

    it('searches at exactly the minimum length', function () {
        search_grid(state: $state)->set('query', 'ali');

        expect($state['search'])->toBe('ali');
    });

    it('honours a custom minimum', function () {
        $extra = fn () => $this->minSearchChars(5);

        search_grid($extra, $state)->set('query', 'alic');
        expect($state['search'])->toBeNull();

        search_grid($extra, $state)->set('query', 'alice');
        expect($state['search'])->toBe('alice');
    });

    it('counts characters, not bytes', function () {
        search_grid(state: $state)->set('query', 'éé'); // four bytes

        expect($state['search'])->toBeNull();
    });

    it('treats "0" as a query', function () {
        search_grid(fn () => $this->minSearchChars(1), $state)->set('query', '0');

        expect($state['search'])->toBe('0');
    });

    it('lets the grid chain the minimum', function () {
        $chained = null;

        search_grid(function () use (&$chained) {
            $chained = $this->minSearchChars(1);
        });

        expect($chained)->toBeInstanceOf(SearchGrid::class);
    });
});

describe('validation', function () {
    it('accepts a null query', function () {
        search_grid()
            ->set('query', 'alice')
            ->set('query', null)
            ->assertHasNoErrors();
    });

    it('accepts a query of 255 characters', function () {
        search_grid()
            ->set('query', str_repeat('a', times: 255))
            ->assertHasNoErrors();
    });

    it('reports a query longer than 255 characters, and keeps it in the input', function () {
        search_grid()
            ->set('query', 'alice')
            ->set('query', str_repeat('a', times: 256))
            ->assertHasErrors('query')
            ->assertSet('query', str_repeat('a', times: 256));
    });
});
