<?php

declare(strict_types=1);

use Illuminate\Support\MessageBag;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Piranha\Grid\Livewire\Concerns\Features\HasFiltering;
use Piranha\Grid\Livewire\Concerns\Features\HasSearch;
use Piranha\Grid\Tests\Support\People;

// @mago-expect lint:file-name
final class ValidatingGrid extends Piranha\Grid\Tests\Support\GridHarness
{
    use HasFiltering;
    use HasSearch;

    #[Validate('required|max:5')]
    public string $note = 'ok';

    public ?string $code = null;

    public static bool $hookCalled = false;

    public static ?string $hookPath = null;

    /**
     * @var array<string, mixed>|null
     */
    public static ?array $hookFilters = null;

    public function check(): void
    {
        $this->validate();
    }

    public function fail(): void
    {
        $this->addError('note', 'Added by the grid.');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return ['code' => ['nullable', 'string', Rule::in(['a', 'b'])]];
    }

    public function updated(string $path): void
    {
        self::$hookPath = $path;
    }

    public function updatedFilters(): void
    {
        self::$hookCalled = true;
        self::$hookFilters = $this->filters;
    }
}

/**
 * @param array{filters: array<string, mixed>, search: ?string}|null $state what the grid used
 */
function validating_grid(?array &$state = null): Livewire\Features\SupportTesting\Testable
{
    return grid(
        ValidatingGrid::class,
        function () {
            $this->column('name', 'Name')->filter('Name');
        },
        function () use (&$state) {
            $state = ['filters' => $this->getFilters(), 'search' => $this->getSearch()];

            return People::dtos();
        },
    );
}

/**
 * @return array{mode: string, rows: list<array{operator: string, value: mixed}>}
 */
function name_contains(string $value): array
{
    return ['mode' => 'and', 'rows' => [['operator' => 'contains', 'value' => $value]]];
}

beforeEach(function () {
    ValidatingGrid::$hookCalled = false;
    ValidatingGrid::$hookPath = null;
    ValidatingGrid::$hookFilters = null;
});

describe('a grid with its own validation', function () {
    it('uses its own rules() for validate()', function () {
        validating_grid()
            ->set('code', 'z')
            ->call('check')
            ->assertHasErrors('code')
            ->assertHasNoErrors('filters')
            ->assertHasNoErrors('query');
    });

    it('does not apply its own rules to the grid state', function () {
        validating_grid()
            ->set('filters.name.value', 'Alice')
            ->assertHasNoErrors()
            ->assertSet('filters.name.value', 'Alice');
    });

    it('does not apply the grid rules to its own properties', function () {
        validating_grid()
            ->set('note', 'far too long')
            ->assertHasNoErrors('filters')
            ->assertSet('note', 'far too long');
    });

    it('validates its own properties with #[Validate]', function () {
        validating_grid()
            ->set('note', 'far too long')
            ->call('check')
            ->assertHasErrors('note');
    });

    it('keeps an error added by the grid when a filter is updated', function () {
        validating_grid()
            ->call('fail')
            ->assertHasErrors('note')
            ->set('filters.name.value', 'Alice')
            ->assertHasErrors('note');
    });

    it('keeps an error added by the grid when a value is invalid', function () {
        validating_grid()
            ->call('fail')
            ->set('filters.name.value', ['x'])
            ->assertHasErrors('note')
            ->assertHasErrors('filters.name.value');
    });

    it('keeps an error added by the grid across a render', function () {
        validating_grid()->call('fail')->assertHasErrors('note')->call('$refresh')->assertHasErrors('note');
    });

    it('still validates the filters when it defines updatedFilters()', function () {
        validating_grid()
            ->set('filters.name.value', ['x'])
            ->assertHasErrors('filters.name.value')
            ->assertSet('filters', ['name' => ['value' => ['x']]]);

        expect(ValidatingGrid::$hookCalled)->toBeTrue();
    });

    it('still calls its own updated() hook', function () {
        validating_grid()->set('filters.name.value', 'Alice');

        expect(ValidatingGrid::$hookPath)->toBe('filters.name.value');
    });

    it('does not touch updates to its own properties', function () {
        validating_grid()->set('code', 'z')->assertSet('code', 'z')->assertHasNoErrors();
    });
});

describe('a value with an error', function () {
    it('is kept in the state, so the user can correct it', function () {
        validating_grid()
            ->set('filters.name.value', ['x'])
            ->assertHasErrors('filters.name.value')
            ->assertSet('filters.name.value', ['x']);
    });

    it('is kept when the grid renders again', function () {
        validating_grid()
            ->set('filters.name.value', ['x'])
            ->call('$refresh')
            ->assertHasErrors('filters.name.value')
            ->assertSet('filters.name.value', ['x']);
    });

    it('is ignored by the grid', function () {
        validating_grid($state)->set('filters.name.value', ['x']);

        expect($state['filters'])->toBeEmpty();
    });

    it('is used once it is corrected', function () {
        validating_grid($state)
            ->set('filters.name.value', ['x'])
            ->set('filters.name.value', 'Alice')
            ->assertHasNoErrors();

        expect($state['filters'])->toBe(['name' => name_contains('Alice')]);
    });

    it('has its error forgotten once it is corrected', function () {
        validating_grid()
            ->set('filters.name.value', ['x'])
            ->assertHasErrors('filters.name.value')
            ->set('filters.name.value', 'Alice')
            ->assertHasNoErrors();
    });

    it('does not stop other state from being used', function () {
        validating_grid($state)->set('filters.name.value', ['x'])->set('query', 'alice');

        expect($state)->toBe(['filters' => [], 'search' => 'alice']);
    });

    it('does not stop a valid filter from being used', function () {
        validating_grid($state)->set('filters.name.value', 'Alice')->set('query', str_repeat('a', times: 256));

        expect($state)->toBe(['filters' => ['name' => name_contains('Alice')], 'search' => null]);
    });

    it('is ignored when it is the search query', function () {
        validating_grid($state)
            ->set('query', str_repeat('a', times: 256))
            ->assertHasErrors('query');

        expect($state['search'])->toBeNull();
    });

    test('each has its own error', function () {
        validating_grid()
            ->set('filters.name.value', ['x'])
            ->set('query', str_repeat('a', times: 256))
            ->assertHasErrors('query')
            ->assertHasErrors('filters.name.value');
    });

    test('the error bag has them all', function () {
        $bag = validating_grid()->set('filters.name.value', ['x'])->errors();

        expect($bag)->toBeInstanceOf(MessageBag::class)->and($bag->keys())->toContain('filters.name.value');
    });

    it('is kept when a whole property is replaced', function () {
        validating_grid()
            ->set('filters', ['name' => ['value' => ['x']]])
            ->assertHasErrors('filters.name.value')
            ->assertSet('filters', ['name' => ['value' => ['x']]]);
    });
});

describe('state the grid could not have produced', function () {
    it('is refused when it is an unknown key', function () {
        expect_rejected(
            fn () => validating_grid()->set('filters.name.nope', 'x'),
            key: 'Invalid grid state',
        );
    });

    it('is refused when it is an unknown filter', function () {
        expect_rejected(
            fn () => validating_grid()->set('filters.password.value', 'x'),
            key: 'Invalid grid state',
        );
    });

    it('is refused, even when it is updated with a valid value', function () {
        expect_rejected(
            fn () => validating_grid()->update(updates: ['query' => 'alice', 'filters.name.nope' => 'x']),
            key: 'Invalid grid state',
        );
    });
});

describe('several updates in one request', function () {
    it('keeps every update, and reports the invalid ones', function () {
        validating_grid($state)
            ->update(updates: ['query' => 'alice', 'filters.name.value' => ['x']])
            ->assertHasErrors('filters.name.value')
            ->assertHasNoErrors('query')
            ->assertSet('query', 'alice')
            ->assertSet('filters', ['name' => ['value' => ['x']]]);

        expect($state)->toBe(['filters' => [], 'search' => 'alice']);
    });

    it('keeps every update when they are all valid', function () {
        validating_grid()
            ->update(updates: ['query' => 'alice', 'filters.name.value' => 'Alice'])
            ->assertHasNoErrors()
            ->assertSet('query', 'alice')
            ->assertSet('filters.name.value', 'Alice');
    });
});

describe('a grid hook for an invalid value', function () {
    it('sees the update and its errors', function () {
        validating_grid()->set('filters.name.value', ['x']);

        expect(ValidatingGrid::$hookCalled)
            ->toBeTrue()
            ->and(ValidatingGrid::$hookFilters)
            ->toBe(['name' => ['value' => ['x']]]);
    });

    it('sees the update when it is valid', function () {
        validating_grid()->set('filters.name.value', 'Alice');

        expect(ValidatingGrid::$hookFilters)->toBe(['name' => ['value' => 'Alice']]);
    });
});
