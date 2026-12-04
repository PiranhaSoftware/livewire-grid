<?php

declare(strict_types=1);

use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Models\Filter;
use Piranha\Grid\Tests\Support\AdvancedFilteringGrid;
use Piranha\Grid\Tests\Support\BareFilter;
use Piranha\Grid\Tests\Support\People;

/**
 * @param (Closure(): void)|null $extra
 */
function advanced_grid(?Closure $extra = null): Testable
{
    return grid(
        AdvancedFilteringGrid::class,
        configure: function () use ($extra) {
            $this->tableName = 'people';

            $this->column('name', 'Name')->filter('Name');
            $this->column('age', 'Age')->filter('Age');
            $this->column('city', 'City')->field('address.city')->filter('City');
            $this->column('email', 'Email'); // no filter

            if ($extra !== null) {
                $extra->call($this);
            }
        },
        // @mago-expect lint:prefer-first-class-callable
        dataset: fn () => People::dtos(),
    );
}

describe('modes', function () {
    it('defaults to "and" for each column with a filter', function () {
        advanced_grid()->assertSet('modes', [
            'name' => 'and',
            'age' => 'and',
            'address__dot__city' => 'and',
        ]);
    });

    it('can be changed', function () {
        advanced_grid()
            ->set('modes.name', 'or')
            ->assertSet('modes.name', 'or')
            ->assertHasNoErrors();
    });

    it('rejects unknown modes', function () {
        expect_rejected(
            fn () => advanced_grid()->set('modes.name', 'xor'),
            key: 'Invalid grid state',
        );
    });

    it('rejects columns that have no filter', function () {
        expect_rejected(
            fn () => advanced_grid()->set('modes.email', 'and'),
            key: 'Invalid grid state',
        );
    });
});

describe('adding filters', function () {
    it('starts with no filters', function () {
        advanced_grid()->assertSet('filters', []);
    });

    it('adds a row with the first operator and an empty value', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->assertSet('filters', ['name' => [['operator' => 'contains', 'value' => '']]]);
    });

    it('allows several rows for the same column', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->call('addFilter', 'name')
            ->assertSet('filters.name', [
                ['operator' => 'contains', 'value' => ''],
                ['operator' => 'contains', 'value' => ''],
            ]);
    });

    it('stores dot notation fields without the dot', function () {
        advanced_grid()
            ->call('addFilter', 'address.city')
            ->assertSet('filters', ['address__dot__city' => [['operator' => 'contains', 'value' => '']]]);
    });

    it('rejects columns that have no filter', function () {
        advanced_grid()->call('addFilter', 'email');
    })->throws(InvalidArgumentException::class, "No filter found for column 'email'.");

    it('rejects fields that are not columns', function () {
        advanced_grid()->call('addFilter', 'password');
    })->throws(InvalidArgumentException::class, "No filter found for column 'password'.");
});

describe('removing filters', function () {
    it('keeps the index of the remaining rows', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->call('addFilter', 'name')
            ->set('filters.name.1.value', 'Bob')
            ->call('removeFilter', 'name', 0)
            ->assertSet('filters', fn (array $filters) => array_keys($filters['name']) === [1])
            ->assertSet('filters.name.1.value', 'Bob');
    });

    it('can add another row after removing one', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->call('addFilter', 'name')
            ->call('removeFilter', 'name', 0)
            ->call('addFilter', 'name')
            ->assertSet('filters', fn (array $filters) => count($filters['name']) === 2);
    });

    it('reports whether a column has filters applied', function () {
        $grid = advanced_grid();
        $hasFiltersApplied = view_value($grid, key: 'hasFiltersApplied');
        $name = view_value($grid, key: 'columns')->get('name');

        expect($hasFiltersApplied($name))->toBeFalse();

        $grid->call('addFilter', 'name');
        expect(view_value($grid, key: 'hasFiltersApplied')($name))->toBeTrue();

        $grid->call('removeFilter', 'name', 0);
        expect(view_value($grid, key: 'hasFiltersApplied')($name))->toBeFalse();
    });
});

describe('resetting filters', function () {
    it('removes every row, in every column', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->call('addFilter', 'name')
            ->call('addFilter', 'age')
            ->call('resetFilters')
            ->assertSet('filters', []);
    });

    it('returns each column to its default mode', function () {
        advanced_grid()
            ->set('modes.name', 'or')
            ->set('modes.age', 'or')
            ->call('resetFilters')
            ->assertSet('modes', [
                'name' => 'and',
                'age' => 'and',
                'address__dot__city' => 'and',
            ]);
    });

    it('lets filters be added again', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->call('resetFilters')
            ->call('addFilter', 'name')
            ->assertSet('filters', ['name' => [['operator' => 'contains', 'value' => '']]]);
    });

    it('leaves no filters applied', function () {
        $grid = advanced_grid()
            ->call('addFilter', 'name')
            ->set('filters.name.0.value', 'Alice')
            ->call('resetFilters');

        expect(view_value($grid, key: 'hasActiveFilters'))->toBeFalse();
    });
});

describe('when the filters match nothing', function () {
    function empty_advanced_grid(): Testable
    {
        use_theme('semantic');

        return grid(
            AdvancedFilteringGrid::class,
            fn () => $this->column('name', 'Name')->filter('Name'),
            fn () => [],
        );
    }

    it('keeps the filter modal and shows the message', function () {
        empty_advanced_grid()
            ->call('addFilter', 'name')
            ->set('filters.name.0.value', 'zzz')
            ->assertSeeHtml('<table')
            ->assertSeeHtml('pg-filtering__advanced-modal')
            ->assertSeeHtml('pg-filtering__advanced-modal__filter__remove-filter')
            ->assertSee('Your query returned no results.');
    });

    it('reports that filters are active', function () {
        $grid = empty_advanced_grid()->call('addFilter', 'name')->set('filters.name.0.value', 'zzz');

        expect(view_value($grid, key: 'hasActiveFilters'))->toBeTrue();
    });

    it('shows only the message when there are no filters', function () {
        empty_advanced_grid()
            ->assertDontSeeHtml('<table')
            ->assertDontSeeHtml('pg-modal')
            ->assertSee('Nothing to see here.');
    });

    it('shows only the message when the rows have no value', function () {
        empty_advanced_grid()
            ->call('addFilter', 'name')
            ->assertDontSeeHtml('pg-modal')
            ->assertSee('Nothing to see here.');
    });
});

describe('editing filters', function () {
    it('accepts an operator and a value', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->set('filters.name.0.operator', 'equals')
            ->set('filters.name.0.value', 'Alice')
            ->assertHasNoErrors()
            ->assertSet('filters.name.0', ['operator' => 'equals', 'value' => 'Alice']);
    });
});

describe('validation', function () {
    it('refuses fields that are not columns', function () {
        expect_rejected(
            fn () => advanced_grid()->set('filters.password', [['operator' => 'contains', 'value' => 'x']]),
            key: 'Invalid grid state',
        );
    });

    it('refuses columns that have no filter', function () {
        expect_rejected(
            fn () => advanced_grid()->set('filters.email', [['operator' => 'contains', 'value' => 'x']]),
            key: 'Invalid grid state',
        );
    });

    it('refuses rows with unexpected keys', function () {
        expect_rejected(
            fn () => advanced_grid()->call('addFilter', 'name')->set('filters.name.0.sql', 'x'),
            key: 'Invalid grid state',
        );
    });

    it('refuses operators the filter does not offer', function () {
        expect_rejected(
            fn () => advanced_grid()->call('addFilter', 'name')->set('filters.name.0.operator', 'drop_table'),
            key: 'Invalid grid state',
        );
    });

    it('reports values that are not strings, and keeps them in the input', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->set('filters.name.0.value', ['x'])
            ->assertHasErrors('filters.name.0.value')
            ->assertSet('filters.name.0.value', ['x']);
    });

    it('keeps the other rows when one has an error', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->call('addFilter', 'name')
            ->set('filters.name.0.value', 'Alice')
            ->set('filters.name.1.value', ['x'])
            ->assertHasErrors('filters.name.1.value')
            ->assertHasNoErrors('filters.name.0.value')
            ->assertSet('filters.name.0.value', 'Alice')
            ->assertSet('filters.name.1.value', ['x']);
    });

    it('shows the error beside the row it belongs to', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->set('filters.name.0.value', ['x'])
            ->assertSeeHtml('pg-filters__errors');
    });

    it('allows a value to be emptied', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->set('filters.name.0.value', 'Alice')
            ->set('filters.name.0.value', '')
            ->set('filters.name.0.value', null)
            ->assertHasNoErrors();
    });

    it('refuses operators that only another column offers', function () {
        expect_rejected(
            fn () => advanced_grid(fn () => $this->column('code', 'Code')->filter('Code'))
                ->call('addFilter', 'name')
                ->set('filters.name.0.operator', 'regex'),
            key: 'Invalid grid state',
        );
    });

    it('accepts any operator the filter offers', function (string $operator) {
        advanced_grid()
            ->call('addFilter', 'name')
            ->set('filters.name.0.operator', $operator)
            ->assertHasNoErrors();
    })->with(['contains', 'equals', 'starts_with', 'ends_with']);

    it('refuses to add a filter that has no operators', function () {
        Filter::addType('bare', BareFilter::class);

        advanced_grid(fn () => $this->column('code', 'Code')->filter('Code', 'bare'))
            ->call('addFilter', 'code');
    })->throws(InvalidArgumentException::class, "filter for column 'code' has no operators");
});

describe('number filter', function () {
    function number_grid(): Testable
    {
        return advanced_grid(fn () => $this->column('score', 'Score')->filter('Score', 'number'));
    }

    it('adds a row with an empty value to bind the inputs to', function () {
        number_grid()
            ->call('addFilter', 'score')
            ->assertSet('filters', ['score' => [['operator' => 'between', 'value' => []]]]);
    });

    it('renders a min and max input for between', function () {
        number_grid()
            ->call('addFilter', 'score')
            ->assertSeeHtml('filters.score.0.value.min')
            ->assertSeeHtml('filters.score.0.value.max');
    });

    it('renders only the input the operator uses', function () {
        number_grid()
            ->call('addFilter', 'score')
            ->set('filters.score.0.operator', 'min')
            ->assertSeeHtml('filters.score.0.value.min')
            ->assertDontSeeHtml('filters.score.0.value.max')
            ->set('filters.score.0.operator', 'max')
            ->assertDontSeeHtml('filters.score.0.value.min')
            ->assertSeeHtml('filters.score.0.value.max');
    });

    it('accepts numbers', function () {
        number_grid()
            ->call('addFilter', 'score')
            ->set('filters.score.0.value.min', '1.5')
            ->set('filters.score.0.value.max', '10')
            ->assertHasNoErrors();
    });

    it('reports non-numeric values, and keeps them in the input', function () {
        number_grid()
            ->call('addFilter', 'score')
            ->set('filters.score.0.value.min', 'abc')
            ->assertHasErrors('filters.score.0.value.min')
            ->assertSet('filters.score.0.value.min', 'abc');
    });

    it('reports unknown keys in the value, and keeps them in the input', function () {
        number_grid()
            ->call('addFilter', 'score')
            ->set('filters.score.0.value.sql', '1')
            ->assertHasErrors('filters.score.0.value')
            ->assertSet('filters.score.0.value.sql', '1');
    });
});

describe('view helpers', function () {
    it('generates input keys for a row', function () {
        $grid = advanced_grid();
        $name = view_value($grid, key: 'columns')->get('name');
        $city = view_value($grid, key: 'columns')->get('city');

        expect(view_value($grid, key: 'filterOperatorKey')($name, i: 2))
            ->toBe('filters.name.2.operator')
            ->and(view_value($grid, key: 'filterValueKey')($name, i: 2))
            ->toBe('filters.name.2.value')
            ->and(view_value($grid, key: 'filterValueKey')($city, i: 0))
            ->toBe('filters.address__dot__city.0.value')
            ->and(view_value($grid, key: 'filterModeKey')($city))
            ->toBe('modes.address__dot__city');
    });

    it('generates the add and remove actions', function () {
        $grid = advanced_grid();
        $name = view_value($grid, key: 'columns')->get('name');

        expect(view_value($grid, key: 'filterAddAction')($name))
            ->toBe("addFilter('name')")
            ->and(view_value($grid, key: 'filterRemoveAction')($name, i: 3))
            ->toBe("removeFilter('name', '3')");
    });

    it('offers and and or modes', function () {
        expect(view_value(advanced_grid(), key: 'filterModeOptions'))->toBe(['and' => 'AND', 'or' => 'OR']);
    });

    it('returns the rows for a column', function () {
        $grid = advanced_grid()->call('addFilter', 'name');
        $name = view_value($grid, key: 'columns')->get('name');
        $email = view_value($grid, key: 'columns')->get('email');

        expect(view_value($grid, key: 'filtersByColumn')($name))
            ->toBe([['operator' => 'contains', 'value' => '']])
            ->and(view_value($grid, key: 'filtersByColumn')($email))
            ->toBeEmpty();
    });

    it('generates a modal id that is a valid javascript identifier', function () {
        $grid = advanced_grid();
        $name = view_value($grid, key: 'columns')->get('name');

        expect(view_value($grid, key: 'filterModalId')($name))->toBe('_peopleNameModal');
    });

    it('generates valid modal ids for uuid table names', function () {
        $grid = grid(
            AdvancedFilteringGrid::class,
            fn () => $this->column('name', 'Name')->filter('Name'),
            // @mago-expect lint:prefer-first-class-callable
            fn () => People::dtos(),
        );

        $name = view_value($grid, key: 'columns')->get('name');

        expect(view_value($grid, key: 'filterModalId')($name))->toMatch('/^_[A-Za-z0-9_]+$/');
    });
});

describe('rendering', function () {
    it('renders a modal for each column with a filter', function () {
        advanced_grid()
            ->assertSee("addFilter('name')")
            ->assertSee("addFilter('address.city')")
            ->assertDontSee("addFilter('email')");
    });

    it('renders inputs for each row', function () {
        advanced_grid()
            ->call('addFilter', 'name')
            ->assertSeeHtml('filters.name.0.value')
            ->assertSeeHtml('filters.name.0.operator');
    });
});
