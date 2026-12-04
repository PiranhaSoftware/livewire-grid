<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\View as ViewFactory;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\FileViewFinder;
use Livewire\Attributes\Locked;
use Piranha\Grid\Models\Theme;

use function array_filter;
use function e;
use function get_object_vars;
use function implode;
use function in_array;
use function is_array;
use function is_int;
use function is_object;
use function is_string;
use function property_exists;
use function view;

/**
 * Required concern. useTheme() can change the runtime theme.
 *
 * @internal
 */
trait Themeable
{
    #[Locked]
    public ?string $theme = null;

    /**
     * @internal
     *
     * @var array<string, array<string, bool>|array<int, string|int>|string>
     */
    private array $_themeClasses = [];

    /**
     * @internal
     *
     * @var array<string, bool>
     */
    private array $_themeClassReplace = [];

    /**
     * @return array<string, mixed>
     */
    abstract protected function getViewData(): array;

    final protected function activateTheme(): void
    {
        /** @var FileViewFinder $finder */
        $finder = ViewFactory::getFinder();

        Theme::activate($finder, $this->theme);
    }

    /**
     * @param list<string> $except
     */
    final protected function generateAttributes(object $data, array $except = []): string
    {
        $structured = $this->getAttributesArray($data, $except);

        $attributes = [];

        foreach ($structured as $attribute => $value) {
            if (is_string($value)) {
                $attributes[] = $attribute . '="' . e($value) . '"';

                continue;
            }

            $attributes[] = e($attribute);
        }

        return implode(' ', $attributes);
    }

    /**
     * @return Closure(object, list<string>): ComponentAttributeBag
     */
    final protected function getAttributeBagFactory(): Closure
    {
        return fn (
            object $data,
            array $except = [],
        ): ComponentAttributeBag => new ComponentAttributeBag($this->getAttributesArray($data, $except));
    }

    /**
     * @param list<string> $except
     *
     * @return array<string, string|bool>
     */
    final protected function getAttributesArray(object $data, array $except = []): array
    {
        if (property_exists($data, 'except') && is_array($data->except)) {
            $except = [...$except, ...$data->except, 'except'];
        }

        $attributes = [];

        // @mago-expect analysis:mixed-assignment $value
        foreach (get_object_vars($data) as $attribute => $value) {
            if (in_array($attribute, $except, strict: true)) {
                continue;
            }

            if (is_string($attribute) && is_string($value)) {
                $attributes[$attribute] = $value;

                continue;
            }

            if (is_int($attribute) && is_string($value) && !in_array($value, $except, strict: true)) {
                $attributes[$value] = true;

                continue;
            }

            if (is_string($attribute) && in_array($value, [null, true], strict: true)) {
                $attributes[$attribute] = true;
            }
        }

        return $attributes;
    }

    /**
     * @return Closure(object, list<string>): string
     */
    final protected function getAttributesGenerator(): Closure
    {
        return $this->generateAttributes(...);
    }

    /**
     * @return Closure(mixed, string): object
     */
    final protected function getDataNormalizer(): Closure
    {
        return $this->normalizeDataObject(...);
    }

    /**
     * @return Closure(string, string): string
     */
    final protected function getThemeClassRenderer(): Closure
    {
        return $this->renderThemeClass(...);
    }

    /**
     * @return Closure(string, array<string, mixed>): View
     */
    final protected function getThemeViewRenderer(): Closure
    {
        return $this->renderTheme(...);
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initThemeable(): array
    {
        return [
            'name' => 'themeable',
            'provides' => [
                'renderTheme' => 'getThemeViewRenderer',
                'normalizeData' => 'getDataNormalizer',
                'generateAttributes' => 'getAttributesGenerator',
                'getAttributeBag' => 'getAttributeBagFactory',
                'renderThemeClass' => 'getThemeClassRenderer',
            ],
        ];
    }

    final protected function normalizeDataObject(mixed $data, string $defaultProp): object
    {
        if (is_string($data)) {
            return (object) [$defaultProp => $data];
        }

        if (is_array($data)) {
            return (object) $data;
        }

        if (!is_object($data)) {
            return (object) [];
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    final protected function renderTheme(string $view, array $data = []): View
    {
        $this->activateTheme();

        $data = $this->getViewData() + $data;

        // @phpstan-ignore argument.type
        return view('piranha-grid.theme::.' . $view, $data);
    }

    final protected function renderThemeClass(string $element, string $existingClasses = ''): string
    {
        // @mago-expect analysis:possibly-invalid-argument false positive
        $newClasses = Arr::toCssClasses($this->_themeClasses[$element] ?? []);

        if ($this->_themeClassReplace[$element] ?? false) {
            return $newClasses;
        }

        return implode(' ', array_filter([$existingClasses, $newClasses]));
    }

    /**
     * @param array<string, bool>|array<int, string|int>|string $classes
     */
    final protected function themeClass(string $element, array|string $classes, bool $replace = false): self
    {
        $this->_themeClasses[$element] = $classes;
        $this->_themeClassReplace[$element] = $replace;

        return $this;
    }

    final protected function useTheme(?string $theme): self
    {
        if ($theme !== null) {
            // throws if the theme does not exist
            new Theme($theme);
        }

        $this->theme = $theme;

        return $this;
    }
}
