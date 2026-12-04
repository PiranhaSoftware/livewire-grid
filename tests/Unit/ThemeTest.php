<?php

declare(strict_types=1);

use Piranha\Grid\Models\Theme;
use Piranha\Grid\Tests\Support\StaticState;

it('registers the default themes', function () {
    expect(new Theme('semantic')->getPath())
        ->toEndWith('resources/views/themes/semantic')
        ->and(new Theme('tailwind')->getPath())
        ->toEndWith('resources/views/themes/tailwind')
        ->and(new Theme('daisyui')->getPath())
        ->toEndWith('resources/views/themes/daisyui');
});

it('uses the last registered theme by default', function () {
    expect(new Theme()->name)->toBe('daisyui');
});

it('can set a default theme', function () {
    Theme::setDefaultTheme('semantic');

    expect(new Theme()->name)->toBe('semantic');
});

it('lets an explicit name override the default', function () {
    Theme::setDefaultTheme('semantic');

    expect(new Theme('daisyui')->name)->toBe('daisyui');
});

it('rejects unknown theme names', function () {
    new Theme('nope');
})->throws(InvalidArgumentException::class, "Theme 'nope' is not recognized.");

it('rejects an unknown default theme', function () {
    Theme::setDefaultTheme('nope');
})->throws(InvalidArgumentException::class, "Theme 'nope' is not recognized.");

it('rejects theme paths that do not exist', function () {
    Theme::addTheme('ghost', '/does/not/exist');
})->throws(InvalidArgumentException::class);

it('accepts custom themes and trims trailing slashes', function () {
    Theme::addTheme('custom', __DIR__ . '/');

    expect(new Theme('custom')->getPath())->toBe(rtrim(__DIR__, characters: '/'));
});

it('throws when constructed before any theme is registered', function () {
    StaticState::reset();

    new Theme();
})->throws(UnexpectedValueException::class, 'No themes have been added.');

describe('additional themes', function () {
    it('never becomes the default theme', function () {
        Theme::addTheme('extra', __DIR__, additional: true);

        expect(new Theme()->name)->toBe('daisyui');
    });

    it('can be selected by name', function () {
        Theme::addTheme('extra', __DIR__, additional: true);

        expect(new Theme('extra')->getPath())->toBe(rtrim(__DIR__, characters: '/'));
    });

    it('sits on top of the default theme stack', function () {
        Theme::addTheme('extra', __DIR__, additional: true);

        expect(array_map('realpath', Theme::stackFor('extra')))->toBe([
            realpath(__DIR__),
            ...array_map('realpath', Theme::stackFor()),
        ]);
    });

    it('does not leak into the main stack', function () {
        Theme::addTheme('extra', __DIR__, additional: true);

        expect(Theme::stackFor('tailwind'))->not->toContain(rtrim(__DIR__, characters: '/'));
    });

    it('cannot be the default theme', function () {
        Theme::addTheme('extra', __DIR__, additional: true);

        Theme::setDefaultTheme('extra');
    })->throws(InvalidArgumentException::class, "Theme 'extra' is not recognized.");
});
