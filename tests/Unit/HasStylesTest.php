<?php

declare(strict_types=1);

use Piranha\Grid\Models\Label;

it('stores classes given as a string', function () {
    expect(new Label('x')->class('a')->classes)->toBe(['a']);
});

it('stores classes given as an array', function () {
    expect(new Label('x')->class(['a', 'b'])->classes)->toBe(['a', 'b']);
});

it('replaces classes on each call', function () {
    expect(new Label('x')->class('a')->class('b')->classes)->toBe(['b']);
});

it('renders classes', function () {
    expect(new Label('x')->class(['a', 'b'])->renderClass())->toBe('a b');
});

it('supports conditional classes', function () {
    $label = new Label('x')->class(['a', 'b' => true, 'c' => false]);

    expect($label->renderClass())->toBe('a b');
});

it('renders extra classes alongside its own', function () {
    expect(
        new Label('x')
            ->class('a')
            ->renderClass('b'),
    )
        ->toBe('a b');
});
