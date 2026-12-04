<?php

declare(strict_types=1);

namespace Piranha\Grid\Providers;

use Illuminate\Support\Facades\Config;
use Override;
use Piranha\Grid\Filters\Contracts\Filterable;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Filter;
use Piranha\Grid\Models\Label;
use Piranha\Grid\Models\Theme;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

use function array_keys;
use function array_map;
use function array_reverse;
use function dirname;
use function file_exists;
use function is_string;
use function resource_path;
use function str_replace;

final class PiranhaGridServiceProvider extends PackageServiceProvider
{
    #[Override]
    public function configurePackage(Package $package): void
    {
        $package->name('piranha-grid')->setBasePath(dirname(__DIR__))->hasConfigFile()->hasViews();
    }

    #[Override]
    public function packageBooted(): void
    {
        $this->configureThemeViews();
    }

    #[Override]
    public function packageRegistered(): void
    {
        $this->registerThemes();
        $this->registerComponents();
    }

    private function configureThemeViews(): void
    {
        /** @var list<string> $themes */
        $themes = Config::array('piranha-grid.themes', []) |> array_keys(...);

        $this->loadViewsFrom([
            ...array_map(static fn (string $theme) => new Theme($theme)->getPath(), $themes),
            new Theme('semantic')->getPath(),
        ], $this->package->viewNamespace() . '.theme');

        Theme::resetActive();
    }

    private function registerComponents(): void
    {
        $config = Config::array('piranha-grid', []);

        if (is_string($config['theme'] ?? null)) {
            Theme::setDefaultTheme($config['theme']);
        }

        /** @var array<string, string> $columns */
        $columns = $config['columns'] ?? [];

        foreach ($columns as $name => $path) {
            Column::addType($name, $path);
        }

        /** @var array<string, string> $labels */
        $labels = $config['labels'] ?? [];

        foreach ($labels as $name => $path) {
            Label::addType($name, $path);
        }

        /** @var array<string, class-string<Filterable>> $filters */
        $filters = $config['filters'] ?? [];

        foreach ($filters as $name => $path) {
            Filter::addType($name, $path);
        }
    }

    private function registerTheme(
        string $name,
        string $path,
        string $namespace,
        string $packagePath,
        string $projectPath,
        bool $additional,
    ): void {
        $fullProjectPath = str_replace($namespace, $projectPath, $path);

        if (file_exists($fullProjectPath)) {
            Theme::addTheme($name, $fullProjectPath, $additional);

            return;
        }

        Theme::addTheme($name, str_replace($namespace, $packagePath, $path), $additional);
    }

    private function registerThemes(): void
    {
        $packagePath = $this->package->basePath('/../resources/views/themes/');
        $projectPath = resource_path('views/vendor/piranha-grid/themes/');
        $namespace = $this->package->viewNamespace() . '::';

        Theme::addTheme('semantic', $packagePath . 'semantic');

        /** @var array<string, string> $themes */
        $themes = Config::array('piranha-grid.themes', []) |> array_reverse(...);

        // theme that are not in the main stack, buy may be used at runtime
        /** @var array<string, string> $additionalThemes */
        $additionalThemes = Config::array('piranha-grid.additional_themes', []) |> array_reverse(...);

        foreach ($themes as $name => $path) {
            $this->registerTheme($name, $path, $namespace, $packagePath, $projectPath, additional: false);
        }

        foreach ($additionalThemes as $name => $path) {
            $this->registerTheme($name, $path, $namespace, $packagePath, $projectPath, additional: true);
        }
    }
}
