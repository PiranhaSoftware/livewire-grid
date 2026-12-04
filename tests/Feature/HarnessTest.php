<?php

declare(strict_types=1);

use Piranha\Grid\Tests\Support\BareGrid;
use Piranha\Grid\Tests\Support\People;

it('renders a grid composed from closures', function () {
    grid(
        BareGrid::class,
        configure: function () {
            $this->column('name', 'Name');
            $this->column('email', 'Email');
        },
        // @mago-expect lint:prefer-first-class-callable
        dataset: fn () => People::dtos(),
    )
        ->assertSee('Name')
        ->assertSee('Alice Archer')
        ->assertSee('erin@example.com');
});

it('shows the no records message for an empty dataset', function () {
    grid(
        BareGrid::class,
        configure: function () {
            $this->column('name', 'Name');
        },
    )->assertSee('Nothing to see here.');
});
