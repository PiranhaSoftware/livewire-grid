<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Piranha\Grid\Filters\TextFilter;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Filter;
use Piranha\Grid\Models\Label;
use Piranha\Grid\Models\Theme;
use ReflectionProperty;

final class StaticState
{
    public static function reset(): void
    {
        self::set(Column::class, 'availableTypes', [
            'text' => 'piranha-grid.theme::columns.text',
        ]);

        self::set(Label::class, 'availableTypes', [
            'text' => 'piranha-grid.theme::labels.text',
        ]);

        self::set(Filter::class, 'availableTypes', [
            'text' => TextFilter::class,
        ]);

        self::set(Theme::class, 'availableThemes', []);
        self::set(Theme::class, 'additionalThemes', []);
        self::set(Theme::class, 'defaultTheme', null);
        self::set(Theme::class, 'activeTheme', null);

        GridHarness::resetHarness();
    }

    /**
     * @return array<string, mixed>
     */
    public static function snapshot(): array
    {
        return [
            'columns' => self::get(Column::class, 'availableTypes'),
            'labels' => self::get(Label::class, 'availableTypes'),
            'filters' => self::get(Filter::class, 'availableTypes'),
            'themes' => self::get(Theme::class, 'availableThemes'),
            'additionalThemes' => self::get(Theme::class, 'additionalThemes'),
            'defaultTheme' => self::get(Theme::class, 'defaultTheme'),
        ];
    }

    /**
     * @param class-string $class
     */
    private static function get(string $class, string $property): mixed
    {
        return new ReflectionProperty($class, $property)->getValue();
    }

    /**
     * @param class-string $class
     */
    private static function set(string $class, string $property, mixed $value): void
    {
        new ReflectionProperty($class, $property)->setValue(null, $value);
    }
}
