<?php

declare(strict_types=1);

use Illuminate\View\ViewException;
use Piranha\Grid\Models\Theme;
use Piranha\Grid\Tests\Support\BareGrid;

/**
 * @return list<string|false>
 */
function active_theme_paths(): array
{
    return array_map('realpath', app('view')->getFinder()->getHints()['piranha-grid.theme']);
}

describe('per-grid themes', function () {
    it('renders a grid with the default theme when none is set', function () {
        grid(BareGrid::class, function () {});

        expect(active_theme_paths()[0])->toBe(theme_path('daisyui'));
    });

    it('renders a grid with its own theme', function () {
        grid(BareGrid::class, function () {
            $this->useTheme('semantic');
        });

        expect(active_theme_paths())->toBe([theme_path('semantic')]);
    });

    it('falls through to later themes, ending with semantic', function () {
        grid(BareGrid::class, function () {
            $this->useTheme('tailwind');
        });

        expect(active_theme_paths())->toBe([theme_path('tailwind'), theme_path('semantic')]);
    });

    it('switches themes between grids on the same page', function () {
        grid(BareGrid::class, function () {
            $this->useTheme('semantic');
        });

        expect(active_theme_paths()[0])->toBe(theme_path('semantic'));

        grid(BareGrid::class, function () {
            $this->useTheme('tailwind');
        });

        expect(active_theme_paths()[0])->toBe(theme_path('tailwind'));
    });

    it('only flushes the view finder when the theme changes', function () {
        $finder = new class(app('files'), []) extends Illuminate\View\FileViewFinder {
            public int $flushes = 0;

            public function flush(): void
            {
                $this->flushes++;

                parent::flush();
            }
        };

        Theme::resetActive();

        Theme::activate($finder, 'tailwind');
        Theme::activate($finder, 'tailwind');
        Theme::activate($finder, 'semantic');

        expect($finder->flushes)->toBe(2);
    });

    it('rejects a theme that is not registered', function () {
        grid(BareGrid::class, function () {
            $this->useTheme('nope');
        });
    })->throws(ViewException::class, "Theme 'nope' is not recognized.");
});

describe('theme stacks', function () {
    it('starts with the requested theme and ends with semantic', function () {
        expect(array_map('realpath', Theme::stackFor('tailwind')))->toBe([
            theme_path('tailwind'),
            theme_path('semantic'),
        ]);
    });

    it('uses the default theme when no name is given', function () {
        expect(array_map('realpath', Theme::stackFor()))->toBe([
            theme_path('daisyui'),
            theme_path('tailwind'),
            theme_path('semantic'),
        ]);
    });
});
