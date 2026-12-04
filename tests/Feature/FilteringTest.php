<?php

declare(strict_types=1);

use Illuminate\View\ViewException;
use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Tests\Support\FilteringGrid;
use Piranha\Grid\Tests\Support\GridHarness;
use Piranha\Grid\Tests\Support\People;

/**
 * @return array{mode: string, rows: list<array{operator: string, value: mixed}>}
 */
function filter_group(string $operator, mixed $value): array
{
    return ['mode' => 'and', 'rows' => [['operator' => $operator, 'value' => $value]]];
}

/**
 * @param (Closure(): void)|null $extra
 * @param array{filters: array<string, mixed>, has: bool}|null $state
 */
function filtering_grid(?Closure $extra = null, ?array &$state = null): Testable
{
    return grid(
        FilteringGrid::class,
        configure: function () use ($extra) {
            $this->column('name', 'Name')->filter('Name');
            $this->column('age', 'Age')->filter('Age');
            $this->column('city', 'City')->field('address.city')->filter('City');
            $this->column('email', 'Email'); // no filter

            if ($extra !== null) {
                $extra->call($this);
            }
        },
        dataset: function () use (&$state) {
            $state = ['filters' => $this->getFilters(), 'has' => $this->hasFilters()];

            return People::dtos();
        },
    );
}

describe('defaults', function () {
    it('starts with no filters', function () {
        filtering_grid(state: $state)->assertSet('filters', []);

        expect($state)->toBe(['filters' => [], 'has' => false]);
    });

    it('applies a default filter on first render', function () {
        filtering_grid(fn () => $this->defaultFilter('name', 'Alice'), $state)
            ->assertSet('filters', ['name' => ['value' => 'Alice']]);

        expect($state['filters'])->toBe(['name' => filter_group('contains', value: 'Alice')]);
    });

    it('applies a default filter with an operator', function () {
        filtering_grid(fn () => $this->defaultFilter('name', 'Alice', 'equals'), $state)
            ->assertSet('filters', ['name' => ['value' => 'Alice', 'operator' => 'equals']]);

        expect($state['filters'])->toBe(['name' => filter_group('equals', value: 'Alice')]);
    });

    it('applies several default filters', function () {
        filtering_grid(fn () => $this->defaultFilters(['name' => 'Alice', 'age' => '34']))
            ->assertSet('filters', ['name' => ['value' => 'Alice'], 'age' => ['value' => '34']]);
    });

    it('stores default filters on dot notation fields without the dot', function () {
        filtering_grid(fn () => $this->defaultFilter('address.city', 'London'))
            ->assertSet('filters', ['address__dot__city' => ['value' => 'London']]);
    });

    it('restores the defaults when reset', function () {
        filtering_grid(fn () => $this->defaultFilter('name', 'Alice'))
            ->set('filters.name.value', 'Bob')
            ->assertSet('filters', ['name' => ['value' => 'Bob']])
            ->call('resetFilters')
            ->assertSet('filters', ['name' => ['value' => 'Alice']]);
    });
});

describe('getFilters', function () {
    it('maps each filter to its field, operator and value', function () {
        filtering_grid(state: $state)->set('filters.name.value', 'Alice');

        expect($state)->toBe([
            'filters' => ['name' => filter_group('contains', value: 'Alice')],
            'has' => true,
        ]);
    });

    it('combines filters on several columns', function () {
        filtering_grid(state: $state)
            ->set('filters.name.value', 'Alice')
            ->set('filters.age.value', '34');

        expect($state['filters'])->toBe([
            'name' => filter_group('contains', value: 'Alice'),
            'age' => filter_group('contains', value: '34'),
        ]);
    });

    it('ignores empty values', function () {
        filtering_grid(state: $state)
            ->set('filters.name.value', 'Alice')
            ->set('filters.name.value', '');

        expect($state)->toBe(['filters' => [], 'has' => false]);
    });

    it('converts dot notation keys back to the field', function () {
        filtering_grid(state: $state)->set('filters.address__dot__city.value', 'London');

        expect($state['filters'])->toBe(['address.city' => filter_group('contains', value: 'London')]);
    });

    it('uses only the first operator of the filter', function () {
        filtering_grid(
            fn () => $this->column('code', 'Code')->filter('Code')->defaultOperator('equals'),
            $state,
        )->set('filters.code.value', 'X1');

        expect($state['filters'])->toBe(['code' => filter_group('equals', value: 'X1')]);
    });

    it('treats "0" as a real value', function () {
        filtering_grid(state: $state)->set('filters.age.value', '0');

        expect($state['filters'])
            ->toBe(['age' => filter_group('contains', value: '0')])
            ->and($state['has'])
            ->toBeTrue();
    });
});

describe('validation', function () {
    it('accepts values for columns with filters', function () {
        filtering_grid()
            ->set('filters.name.value', 'Alice')
            ->assertHasNoErrors()
            ->set('filters.address__dot__city.value', 'London')
            ->assertHasNoErrors();
    });

    it('refuses fields that are not columns', function () {
        expect_rejected(
            fn () => filtering_grid()->set('filters.password.value', 'x'),
            key: 'Invalid grid state',
        );
    });

    it('refuses columns that have no filter', function () {
        expect_rejected(
            fn () => filtering_grid()->set('filters.email.value', 'x'),
            key: 'Invalid grid state',
        );
    });

    it('reports non-string values, and keeps them in the input', function () {
        filtering_grid()
            ->set('filters.name.value', ['x'])
            ->assertHasErrors('filters.name.value')
            ->assertSet('filters.name.value', ['x']);
    });

    it('refuses unknown keys in a row', function () {
        expect_rejected(
            fn () => filtering_grid()->set('filters.name.nope', 'x'),
            key: 'Invalid grid state',
        );
    });

    it('refuses operators the filter does not have', function () {
        expect_rejected(
            fn () => filtering_grid()->set('filters.name.operator', 'regex'),
            key: 'Invalid grid state',
        );
    });

    it('refuses dot notation keys', function () {
        expect_rejected(
            fn () => filtering_grid()->set('filters.address.city.value', 'London'),
            key: 'Invalid grid state',
        );
    });

    it('keeps the value the user typed when it is invalid', function () {
        filtering_grid()
            ->set('filters.name.value', 'Alice')
            ->set('filters.name.value', ['x'])
            ->assertHasErrors('filters.name.value')
            ->assertSet('filters.name.value', ['x']);
    });

    it('ignores a filter that has an error', function () {
        filtering_grid(state: $state)->set('filters.name.value', ['x']);

        expect($state)->toBe(['filters' => [], 'has' => false]);
    });

    it('shows the error beside the filter', function () {
        filtering_grid()
            ->set('filters.name.value', ['x'])
            ->assertSeeHtml('pg-filters__errors')
            ->assertSee('must be a string');
    });

    it('forgets the error once the value is corrected', function () {
        filtering_grid()
            ->set('filters.name.value', ['x'])
            ->assertHasErrors('filters.name.value')
            ->set('filters.name.value', 'Alice')
            ->assertHasNoErrors()
            ->assertDontSeeHtml('pg-filters__errors');
    });

    it('keeps the error until the value is corrected', function () {
        filtering_grid()
            ->set('filters.name.value', ['x'])
            ->set('filters.age.value', '3')
            ->assertHasErrors('filters.name.value')
            ->assertSeeHtml('pg-filters__errors');
    });

    it('keeps the filters the user can still use when another has an error', function () {
        filtering_grid(state: $state)
            ->set('filters.name.value', 'Alice')
            ->set('filters.age.value', ['x'])
            ->assertHasErrors('filters.age.value')
            ->assertSet('filters.name.value', 'Alice')
            ->assertSet('filters.age.value', ['x']);

        expect($state['filters'])->toBe(['name' => filter_group('contains', value: 'Alice')]);
    });

    it('shows an invalid default filter with its error, and ignores it', function () {
        filtering_grid(fn () => $this->defaultFilter('name', ['x']), $state)
            ->assertHasErrors('filters.name.value')
            ->assertSet('filters.name.value', ['x']);

        expect($state['filters'])->toBeEmpty();
    });
});

describe('select filter', function () {
    it('renders a select with options and filters by value', function () {
        filtering_grid(fn () => $this
            ->column('team', 'Team')
            ->filter('Team', 'select')
            ->options([
                'a' => 'Team A',
                'b' => 'Team B',
            ]), $state)
            ->assertSeeHtml('filters.team.value')
            ->assertSeeHtml('<option value="a">Team A</option>')
            ->set('filters.team.value', 'b');

        expect($state['filters'])->toBe(['team' => filter_group('equals', value: 'b')]);
    });
});

describe('bound options', function () {
    it('renders the options from a grid method', function () {
        GridHarness::$optionsUsing = fn () => ['a' => 'Team A', 'b' => 'Team B'];

        filtering_grid(fn () => $this->column('team', 'Team')->filter('Team', 'select')->optionsFrom('teamOptions'))
            ->assertSeeHtml('<option value="a">Team A</option>')
            ->assertSeeHtml('<option value="b">Team B</option>');
    });

    it('supports the multiselect filter', function () {
        GridHarness::$optionsUsing = fn () => ['a' => 'Team A'];

        filtering_grid(
            fn () => $this
                ->column('team', 'Team')
                ->filter('Team', 'multiselect')
                ->optionsFrom('teamOptions'),
        )
            ->assertSeeHtml('<option value="a">Team A</option>');
    });

    it('updates the options when the grid renders again', function () {
        $teams = ['a' => 'Team A'];

        GridHarness::$optionsUsing = function () use (&$teams) {
            return $teams;
        };

        $grid = filtering_grid(
            fn () => $this
                ->column('team', 'Team')
                ->filter('Team', 'select')
                ->optionsFrom('teamOptions'),
        )
            ->assertSeeHtml('<option value="a">Team A</option>')
            ->assertDontSeeHtml('Team B');

        $teams = ['a' => 'Team A', 'b' => 'Team B'];

        $grid->set('filters.team.value', 'a')->assertSeeHtml('<option value="b">Team B</option>');
    });

    it('uses whichever of options and optionsFrom was called last', function () {
        GridHarness::$optionsUsing = fn () => ['a' => 'Bound'];

        filtering_grid(
            fn () => $this
                ->column('team', 'Team')
                ->filter('Team', 'select')
                ->options(['x' => 'Static'])
                ->optionsFrom('teamOptions'),
        )
            ->assertSeeHtml('<option value="a">Bound</option>')
            ->assertDontSeeHtml('Static');

        filtering_grid(fn () => $this
            ->column('team', 'Team')
            ->filter('Team', 'select')
            ->optionsFrom('teamOptions')
            ->options(['x' => 'Static']))
            ->assertSeeHtml('<option value="x">Static</option>')
            ->assertDontSeeHtml('Bound');
    });

    it('rejects a method that does not exist', function () {
        test()->withoutExceptionHandling();

        filtering_grid(fn () => $this->column('team', 'Team')->filter('Team', 'select')->optionsFrom('nope'));
    })->throws(ViewException::class, "The options method 'nope' does not exist");
});

describe('multiselect filter with tom-select', function () {
    it('stays a native multiple select that is enhanced when tom-select is loaded', function () {
        filtering_grid(fn () => $this
            ->column('team', 'Team')
            ->filter('Team', 'multiselect')
            ->options(['a' => 'Team A']))
            ->assertSeeHtml('wire:ignore')
            ->assertSeeHtml('typeof window.TomSelect')
            ->assertSeeHtml('<option value="a">Team A</option>')
            ->assertSeeHtml('wire:model.live="filters.team.value"');
    });

    it('replaces the wrapper when the options change', function () {
        $teams = ['a' => 'Team A'];

        GridHarness::$optionsUsing = function () use (&$teams) {
            return $teams;
        };

        $grid = filtering_grid(
            fn () => $this
                ->column('team', 'Team')
                ->filter('Team', 'multiselect')
                ->optionsFrom('teamOptions'),
        );

        $key = static fn (string $html): ?string => preg_match('/wire:key="(pg-multiselect-[a-f0-9]+)"/', $html, $m)
            ? $m[1]
            : null;

        $before = $key($grid->html());

        $teams = ['a' => 'Team A', 'b' => 'Team B'];

        $after = $key($grid->set('filters.team.value', ['a'])->html());

        expect($before)->not->toBeNull()->and($after)->not->toBeNull()->and($after)->not->toBe($before);
    });
});

describe('date filter', function () {
    it('renders date inputs for the operator and stores the day', function () {
        filtering_grid(fn () => $this->column('joined', 'Joined')->filter('Joined', 'date'), $state)
            ->assertSeeHtml('type="date"')
            ->assertSeeHtml('wire:model.live="filters.joined.value.from"')
            ->assertSeeHtml('wire:model.live="filters.joined.value.to"')
            ->set('filters.joined.value.from', '2026-03-10');

        expect($state['filters'])->toBe(['joined' => filter_group('between', value: [
            'from' => '2026-03-10',
            'to' => null,
        ])]);
    });

    it('rejects a value that is not a Y-m-d date', function () {
        filtering_grid(fn () => $this->column('joined', 'Joined')->filter('Joined', 'date'))
            ->set('filters.joined.value.from', '10/03/2026')
            ->assertHasErrors('filters.joined.value.from')
            ->assertSet('filters.joined.value.from', '10/03/2026');
    });
});

describe('filter params', function () {
    it('limit the date inputs in the browser', function () {
        Carbon\Carbon::setTestNow('2026-03-10 09:00:00');

        filtering_grid(fn () => $this
            ->column('joined', 'Joined')
            ->filter('Joined', 'date')
            ->params(['min' => 'today', 'max' => '2026-03-31', 'weekdays' => [1, 2, 3, 4, 5]]))
            ->assertSeeHtml('min="2026-03-10"')
            ->assertSeeHtml('max="2026-03-31"')
            ->assertSeeHtml('data-weekdays="1,2,3,4,5"');

        Carbon\Carbon::setTestNow();
    });

    it('leave the date inputs alone without params', function () {
        filtering_grid(fn () => $this->column('joined', 'Joined')->filter('Joined', 'date'))
            ->assertDontSeeHtml(' min="')
            ->assertDontSeeHtml(' max="')
            ->assertDontSeeHtml('data-weekdays');
    });

    it('reject a day in the past on the server', function () {
        Carbon\Carbon::setTestNow('2026-03-10 09:00:00');

        try {
            filtering_grid(fn () => $this
                ->column('joined', 'Joined')
                ->filter('Joined', 'date')
                ->params(['min' => 'today']))
                ->set('filters.joined.value.from', '2026-03-09')
                ->assertHasErrors('filters.joined.value.from')
                ->assertSet('filters.joined.value.from', '2026-03-09');
        } finally {
            Carbon\Carbon::setTestNow();
        }
    });

    it('reject a weekend on the server, and keep it in the input', function () {
        // 2026-03-14 is a Saturday
        filtering_grid(fn () => $this
            ->column('joined', 'Joined')
            ->filter('Joined', 'date')
            ->params(['weekdays' => [1, 2, 3, 4, 5]]), $state)
            ->set('filters.joined.value.from', '2026-03-14')
            ->assertHasErrors('filters.joined.value.from')
            ->assertSet('filters.joined.value.from', '2026-03-14');

        expect($state['filters'])->toBeEmpty();
    });

    it('keep other filters when a weekend is rejected', function () {
        // 2026-03-14 is a Saturday
        filtering_grid(fn () => $this
            ->column('joined', 'Joined')
            ->filter('Joined', 'date')
            ->params(['weekdays' => [1, 2, 3, 4, 5]]), $state)
            ->set('filters.name.value', 'Alice')
            ->set('filters.joined.value.from', '2026-03-14')
            ->assertHasErrors('filters.joined.value.from')
            ->assertSet('filters.name.value', 'Alice')
            ->assertSet('filters.joined.value.from', '2026-03-14');

        expect($state['filters'])->toBe(['name' => filter_group('contains', value: 'Alice')]);
    });

    it('name the field after its column and the last part of its path', function () {
        // 2026-03-14 is a Saturday
        $errors = filtering_grid(fn () => $this
            ->column('joined', 'Joined')
            ->filter('Joined', 'date')
            ->params(['weekdays' => [1, 2, 3, 4, 5]]))
            ->set('filters.joined.value.from', '2026-03-14')
            ->errors()
            ->get('filters.joined.value.from');

        expect($errors)->toBe(['The Joined from field must be a day that is available.']);
    });

    it('accept an allowed day', function () {
        // 2026-03-13 is a Friday
        filtering_grid(fn () => $this
            ->column('joined', 'Joined')
            ->filter('Joined', 'date')
            ->params(['weekdays' => [1, 2, 3, 4, 5]]), $state)
            ->set('filters.joined.value.from', '2026-03-13')
            ->assertHasNoErrors();

        expect($state['filters'])->toHaveKey('joined');
    });

    it('fail when the grid is configured with a bad param', function () {
        test()->withoutExceptionHandling();

        filtering_grid(fn () => $this->column('joined', 'Joined')->filter('Joined', 'date')->params(['nope' => 1]));
    })->throws(ViewException::class, "does not accept the param 'nope'");
});

describe('time filter', function () {
    it('renders time inputs for the operator and stores the time', function () {
        filtering_grid(fn () => $this->column('shift', 'Shift')->filter('Shift', 'time'), $state)
            ->assertSeeHtml('type="time"')
            ->assertSeeHtml('wire:model.live="filters.shift.value.from"')
            ->assertSeeHtml('wire:model.live="filters.shift.value.to"')
            ->set('filters.shift.value.from', '09:30');

        expect($state['filters'])->toBe(['shift' => filter_group('between', value: [
            'from' => '09:30',
            'to' => null,
        ])]);
    });

    it('rejects a value that is not an H:i time', function () {
        filtering_grid(fn () => $this->column('shift', 'Shift')->filter('Shift', 'time'))
            ->set('filters.shift.value.from', '9.30pm')
            ->assertHasErrors('filters.shift.value.from')
            ->assertSet('filters.shift.value.from', '9.30pm');
    });
});

describe('multiselect filter', function () {
    it('renders a multiple select with options and filters by the selected values', function () {
        filtering_grid(fn () => $this
            ->column('team', 'Team')
            ->filter('Team', 'multiselect')
            ->options([
                'a' => 'Team A',
                'b' => 'Team B',
            ]), $state)
            ->assertSeeHtml('filters.team.value')
            ->assertSeeHtml('<option value="a">Team A</option>')
            ->assertSeeHtml('multiple')
            ->set('filters.team.value', ['a', 'b']);

        expect($state['filters'])->toBe(['team' => filter_group('in', value: ['a', 'b'])]);
    });

    it('rejects values that are not lists of scalars', function () {
        filtering_grid(fn () => $this
            ->column('team', 'Team')
            ->filter('Team', 'multiselect')
            ->options(['a' => 'Team A']))
            ->set('filters.team.value', [['a']])
            ->assertHasErrors('filters.team.value.0')
            ->assertSet('filters.team.value', [['a']]);
    });
});

describe('number filter', function () {
    it('renders a min and max input for between', function () {
        filtering_grid(fn () => $this->column('score', 'Score')->filter('Score', 'number'))
            ->assertSeeHtml('filters.score.value.min')
            ->assertSeeHtml('filters.score.value.max');
    });

    it('uses the first operator, with numbers as values', function () {
        filtering_grid(fn () => $this->column('score', 'Score')->filter('Score', 'number'), $state)
            ->set('filters.score.value.min', '10')
            ->set('filters.score.value.max', '20.5');

        expect($state['filters'])->toBe(['score' => filter_group('between', ['min' => 10, 'max' => 20.5])]);
    });

    it('leaves a bound open when it is empty', function () {
        filtering_grid(fn () => $this->column('score', 'Score')->filter('Score', 'number'), $state)
            ->set('filters.score.value.min', '10')
            ->set('filters.score.value.max', '');

        expect($state['filters'])->toBe(['score' => filter_group('between', ['min' => 10, 'max' => null])]);
    });

    it('renders only the input for a single operator', function () {
        filtering_grid(fn () => $this->column('score', 'Score')->filter('Score', 'number')->onlyOperators('min'))
            ->assertSeeHtml('filters.score.value.min')
            ->assertDontSeeHtml('filters.score.value.max');
    });

    it('passes a single number to a single operator', function () {
        filtering_grid(fn () => $this
            ->column('score', 'Score')
            ->filter('Score', 'number')
            ->onlyOperators('min'), $state)
            ->set('filters.score.value.min', '10');

        expect($state['filters'])->toBe(['score' => filter_group('min', value: 10)]);
    });

    it('treats 0 as a real value', function () {
        filtering_grid(fn () => $this
            ->column('score', 'Score')
            ->filter('Score', 'number')
            ->onlyOperators('max'), $state)
            ->set('filters.score.value.max', '0');

        expect($state['filters'])
            ->toBe(['score' => filter_group('max', value: 0)])
            ->and($state['has'])
            ->toBeTrue();
    });

    it('rejects non-numeric values', function () {
        filtering_grid(fn () => $this->column('score', 'Score')->filter('Score', 'number'))
            ->set('filters.score.value.min', 'abc')
            ->assertHasErrors('filters.score.value.min')
            ->assertSet('filters.score.value.min', 'abc');
    });
});

describe('boolean filter', function () {
    it('renders yes and no options', function () {
        filtering_grid(fn () => $this->column('active', 'Active')->filter('Active', 'boolean'))
            ->assertSeeHtml('filters.active.value')
            ->assertSeeHtml('<option value="1">Yes</option>')
            ->assertSeeHtml('<option value="0">No</option>');
    });

    it('can use custom option labels', function () {
        filtering_grid(fn () => $this
            ->column('active', 'Active')
            ->filter('Active', 'boolean')
            ->options(['1' => 'Enabled', '0' => 'Disabled']))
            ->assertSeeHtml('<option value="1">Enabled</option>')
            ->assertDontSeeHtml('<option value="1">Yes</option>');
    });

    it('passes a boolean to the filter', function (string $input, bool $expected) {
        filtering_grid(fn () => $this->column('active', 'Active')->filter('Active', 'boolean'), $state)
            ->set('filters.active.value', $input);

        expect($state['filters'])->toBe(['active' => filter_group('equals', $expected)]);
    })->with([
        'yes' => ['1', true],
        'no' => ['0', false],
    ]);

    it('treats "no" as an applied filter', function () {
        filtering_grid(fn () => $this->column('active', 'Active')->filter('Active', 'boolean'), $state)
            ->set('filters.active.value', '0');

        expect($state['has'])->toBeTrue();
    });

    it('is inactive again when set back to any', function () {
        filtering_grid(fn () => $this->column('active', 'Active')->filter('Active', 'boolean'), $state)
            ->set('filters.active.value', '0')
            ->set('filters.active.value', '');

        expect($state)->toBe(['filters' => [], 'has' => false]);
    });

    it('rejects other values', function () {
        filtering_grid(fn () => $this->column('active', 'Active')->filter('Active', 'boolean'))
            ->set('filters.active.value', 'maybe')
            ->assertHasErrors('filters.active.value')
            ->assertSet('filters.active.value', 'maybe');
    });
});

describe('resetting', function () {
    it('clears the filters', function () {
        filtering_grid(state: $state)
            ->set('filters.name.value', 'Alice')
            ->set('filters.age.value', '34')
            ->call('resetFilters')
            ->assertSet('filters', []);

        expect($state)->toBe(['filters' => [], 'has' => false]);
    });

    it('clears number and boolean filters', function () {
        filtering_grid(fn () => $this->column('score', 'Score')->filter('Score', 'number'), $state)
            ->set('filters.score.value.min', '10')
            ->call('resetFilters')
            ->assertSet('filters', []);

        expect($state['has'])->toBeFalse();
    });
});

describe('when the filters match nothing', function () {
    it('keeps the filters and shows the message', function () {
        use_theme('semantic');

        grid(FilteringGrid::class, fn () => $this->column('name', 'Name')->filter('Name'), fn () => [])
            ->set('filters.name.value', 'zzz')
            ->assertSeeHtml('<table')
            ->assertSeeHtml('pg-filter-row')
            ->assertSeeHtml('filters.name.value')
            ->assertSee('Your query returned no results.');
    });

    it('keeps the filters when a number or boolean filter is applied', function (string $type, string $path) {
        use_theme('semantic');

        grid(FilteringGrid::class, fn () => $this->column('score', 'Score')->filter('Score', $type), fn () => [])
            ->set($path, $type === 'number' ? '5' : '0')
            ->assertSeeHtml('pg-filter-row')
            ->assertSee('Your query returned no results.');
    })->with([
        'number' => ['number', 'filters.score.value.min'],
        'boolean' => ['boolean', 'filters.score.value'],
    ]);

    it('shows only the message when there are no filters', function () {
        use_theme('semantic');

        grid(FilteringGrid::class, fn () => $this->column('name', 'Name')->filter('Name'), fn () => [])
            ->assertDontSeeHtml('<table')
            ->assertDontSeeHtml('pg-filter-row')
            ->assertSee('Nothing to see here.');
    });

    it('shows only the message when filters are empty', function () {
        use_theme('semantic');

        grid(FilteringGrid::class, fn () => $this->column('name', 'Name')->filter('Name'), fn () => [])
            ->set('filters.name.value', '')
            ->assertDontSeeHtml('pg-filter-row')
            ->assertSee('Nothing to see here.');
    });
});

describe('rendering', function () {
    it('renders an input for each column with a filter', function () {
        filtering_grid()
            ->assertSeeHtml('filters.name')
            ->assertSeeHtml('filters.age')
            ->assertSeeHtml('filters.address__dot__city');
    });

    it('renders no input for columns without a filter', function () {
        filtering_grid()->assertDontSeeHtml('filters.email');
    });

    it('provides the model key for a column', function () {
        $filterValueKey = view_value(filtering_grid(), key: 'filterValueKey');
        $city = view_value(filtering_grid(), key: 'columns')->get('city');

        expect($filterValueKey($city, i: 0))->toBe('filters.address__dot__city.value');
    });
});

describe('text filter params', function () {
    it('reject text that is too short on the server, and keep it in the input', function () {
        filtering_grid(fn () => $this->column('code', 'Code')->filter('Code')->params(['min' => 3]), $state)
            ->set('filters.code.value', 'ab')
            ->assertHasErrors('filters.code.value')
            ->assertSet('filters.code.value', 'ab');

        expect($state['filters'])->toBeEmpty();
    });

    it('reject text that is too long on the server', function () {
        filtering_grid(fn () => $this->column('code', 'Code')->filter('Code')->params(['max' => 3]), $state)
            ->set('filters.code.value', 'abcd')
            ->assertHasErrors('filters.code.value');

        expect($state['filters'])->toBeEmpty();
    });

    it('accept text within the limits', function () {
        filtering_grid(fn () => $this->column('code', 'Code')->filter('Code')->params(['min' => 2, 'max' => 4]), $state)
            ->set('filters.code.value', 'abc')
            ->assertHasNoErrors();

        expect($state['filters'])->toHaveKey('code');
    });

    it('keep other filters when text is rejected', function () {
        filtering_grid(fn () => $this->column('code', 'Code')->filter('Code')->params(['min' => 3]), $state)
            ->set('filters.name.value', 'Alice')
            ->set('filters.code.value', 'ab')
            ->assertHasErrors('filters.code.value')
            ->assertSet('filters.name.value', 'Alice');

        expect($state['filters'])->toBe(['name' => filter_group('contains', value: 'Alice')]);
    });

    it('name the field after its column', function () {
        $errors = filtering_grid(fn () => $this->column('code', 'Code')->filter('Code')->params(['min' => 3]))
            ->set('filters.code.value', 'ab')
            ->errors()
            ->get('filters.code.value');

        expect($errors)->toBe(['The Code field must be at least 3 characters.']);
    });

    it('apply to every operator', function (string $operator) {
        filtering_grid(fn () => $this->column('code', 'Code')->filter('Code')->params(['min' => 3]))
            ->set('filters.code.operator', $operator)
            ->set('filters.code.value', 'ab')
            ->assertHasErrors('filters.code.value');
    })->with(['contains', 'equals', 'starts_with', 'ends_with']);

    it('fail when the grid is configured with a bad param', function () {
        test()->withoutExceptionHandling();

        filtering_grid(fn () => $this->column('code', 'Code')->filter('Code')->params(['min' => 5, 'max' => 2]));
    })->throws(ViewException::class, "'min' parameter must not be greater than its 'max' parameter");
});
