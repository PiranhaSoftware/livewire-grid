<?php

declare(strict_types=1);

use Livewire\Features\SupportTesting\Testable;
use Piranha\Grid\Tests\Support\FilteringGrid;
use Piranha\Grid\Tests\Support\People;
use Piranha\Toast\Providers\PiranhaToastServiceProvider;

function toast_grid(): Testable
{
    return grid(
        FilteringGrid::class,
        configure: function () {
            $this->column('name', 'Name')->filter('Name');
            $this->column('age', 'Age')->filter('Age');
        },
        // @mago-expect lint:prefer-first-class-callable
        dataset: fn () => People::dtos(),
    );
}

beforeEach(function () {
    app()->register(PiranhaToastServiceProvider::class);
});

it('toasts grid validation errors', function () {
    toast_grid()
        ->set('filters.name.value', ['x'])
        ->assertHasErrors('filters.name.value')
        ->assertDispatched(
            'piranha-toast',
            fn (string $event, array $params): bool => (
                count($params['toasts']) === 1
                && $params['toasts'][0]['type'] === 'error'
                && str_contains((string) $params['toasts'][0]['message'], 'must be a string')
            ),
        );
});

it('does not toast when the grid is valid', function () {
    toast_grid()->set('filters.name.value', 'Alice')->assertNotDispatched('piranha-toast');
});

it('does not repeat a toast for an error that is already showing', function () {
    toast_grid()
        ->set('filters.name.value', ['x'])
        ->assertDispatched('piranha-toast')
        // unrelated update re-validates the grid, but the error is unchanged
        ->set('filters.age.value', '3')
        ->assertNotDispatched('piranha-toast');
});

it('does not toast when toast_errors is disabled', function () {
    config()->set('piranha-grid.toast_errors', false);

    toast_grid()
        ->set('filters.name.value', ['x'])
        ->assertHasErrors('filters.name.value')
        ->assertNotDispatched('piranha-toast');
});

it('still shows the error beside the filter when toasting', function () {
    toast_grid()->set('filters.name.value', ['x'])->assertSee('must be a string');
});

it('hides the inline error when toast_hides_errors is on', function () {
    config()->set('piranha-grid.toast_hides_errors', true);

    toast_grid()
        ->set('filters.name.value', ['x'])
        ->assertHasErrors('filters.name.value')
        ->assertDispatched('piranha-toast')
        ->assertDontSeeHtml('pg-filters__errors');
});

it('keeps the inline error when toasts are off, even if toast_hides_errors is on', function () {
    config()->set('piranha-grid.toast_errors', false);
    config()->set('piranha-grid.toast_hides_errors', true);

    toast_grid()->set('filters.name.value', ['x'])->assertSeeHtml('pg-filters__errors');
});
