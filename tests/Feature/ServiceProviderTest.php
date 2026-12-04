<?php

declare(strict_types=1);

use Illuminate\Support\ServiceProvider;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Filter;
use Piranha\Grid\Models\Label;
use Piranha\Grid\Models\Theme;
use Piranha\Grid\Providers\PiranhaGridServiceProvider;
use Piranha\Grid\Tests\Support\BareFilter;

/**
 * The absolute path of a bundled theme.
 */
function theme_path(string $theme): string
{
    return dirname(__DIR__, levels: 2) . '/resources/views/themes/' . $theme;
}

describe('themes', function () {
    it('registers the bundled themes', function () {
        expect(realpath(new Theme('semantic')->getPath()))
            ->toBe(theme_path('semantic'))
            ->and(realpath(new Theme('daisyui')->getPath()))
            ->toBe(theme_path('daisyui'));
    });

    it('defaults to the last theme registered', function () {
        expect(new Theme()->name)->toBe('daisyui');
    });

    it('uses the themes in the config', function () {
        $this->bootWith(['piranha-grid.themes' => ['daisyui' => theme_path('daisyui')]]);

        expect(new Theme()->name)->toBe('daisyui');
    });

    it('rejects a theme in the config that does not exist', function () {
        $this->bootWith(['piranha-grid.theme' => 'nope']);
    })->throws(InvalidArgumentException::class, "Theme 'nope' is not recognized.");
});

describe('theme views', function () {
    it('looks in the default theme first, then in the semantic theme', function () {
        $hints = app('view')->getFinder()->getHints()['piranha-grid.theme'];

        expect(array_map('realpath', $hints))->toBe([
            theme_path('daisyui'),
            theme_path('tailwind'),
            theme_path('semantic'),
        ]);
    });

    it('looks in the theme in the config first', function () {
        $this->bootWith(['piranha-grid.themes' => ['semantic' => theme_path('semantic')]]);

        $hints = app('view')->getFinder()->getHints()['piranha-grid.theme'];

        expect(array_map('realpath', $hints))->toBe([theme_path('semantic'), theme_path('semantic')]);
    });

    it('uses the views a theme overrides', function () {
        $finder = app('view')->getFinder();

        expect(realpath($finder->find('piranha-grid.theme::columns.actions')))
            ->toBe(theme_path('daisyui') . '/columns/actions.blade.php');
    });

    it('falls back to the semantic theme for views a theme does not override', function () {
        $finder = app('view')->getFinder();

        expect(realpath($finder->find('piranha-grid.theme::columns.link')))
            ->toBe(theme_path('semantic') . '/columns/link.blade.php');
    });

    it('registers the package views', function () {
        expect(view()->exists('piranha-grid::component'))->toBeTrue();
    });
});

describe('types in the config', function () {
    it('registers the column types', function () {
        foreach (config('piranha-grid.columns') as $type => $view) {
            expect(new Column('x', 'X', $type)->getViewPath())->toBe($view);
        }
    });

    it('registers the label types', function () {
        foreach (config('piranha-grid.labels') as $type => $view) {
            expect(new Label('X', $type)->getViewPath())->toBe($view);
        }
    });

    it('registers the filter types', function () {
        foreach (config('piranha-grid.filters') as $type => $class) {
            expect(new Filter('X', $type)->handler())->toBeInstanceOf($class);
        }
    });

    it('registers custom column types', function () {
        $this->bootWith([
            'piranha-grid.columns' => [...config('piranha-grid.columns'), 'badge' => 'my::badge'],
        ]);

        expect(new Column('x', 'X', 'badge')->getViewPath())->toBe('my::badge');
    });

    it('registers custom label types', function () {
        $this->bootWith([
            'piranha-grid.labels' => [...config('piranha-grid.labels'), 'icon' => 'my::icon'],
        ]);

        expect(new Label('X', 'icon')->getViewPath())->toBe('my::icon');
    });

    it('registers custom filter types', function () {
        $this->bootWith([
            'piranha-grid.filters' => [...config('piranha-grid.filters'), 'date' => BareFilter::class],
        ]);

        expect(new Filter('X', 'date')->handler())->toBeInstanceOf(BareFilter::class);
    });

    it('lets the config override a built-in type', function () {
        $this->bootWith([
            'piranha-grid.columns' => [...config('piranha-grid.columns'), 'text' => 'my::text'],
        ]);

        expect(new Column('x', 'X')->getViewPath())->toBe('my::text');
    });

    it('does not know types that are not registered', function () {
        new Column('x', 'X', 'badge');
    })->throws(InvalidArgumentException::class, "Column type 'badge' is not recognized.");
});

describe('filter types', function () {
    it('provide the default operators of a filter', function () {
        expect(array_keys(new Filter('Name')->operators))->toBe([
            'contains',
            'equals',
            'starts_with',
            'ends_with',
        ]);
    });

    it('provide the default view of a filter', function () {
        expect(new Filter('Name')->getViewPath())->toBe('piranha-grid.theme::filters.text');
    });
});

describe('publishing', function () {
    it('can publish the config', function () {
        $paths = ServiceProvider::pathsToPublish(PiranhaGridServiceProvider::class, 'piranha-grid-config');

        expect(array_map('realpath', array_keys($paths)))->toBe([
            dirname(__DIR__, levels: 2) . '/config/piranha-grid.php',
        ]);
    });

    it('can publish the views', function () {
        $paths = ServiceProvider::pathsToPublish(PiranhaGridServiceProvider::class, 'piranha-grid-views');

        expect(array_map('realpath', array_keys($paths)))->toBe([dirname(__DIR__, levels: 2) . '/resources/views']);
    });

    it('has default config', function () {
        expect(config('piranha-grid'))
            ->toHaveKeys(['columns', 'labels', 'filters', 'themes'])
            ->and(config('piranha-grid.theme'))
            ->toBeNull();
    });
});
