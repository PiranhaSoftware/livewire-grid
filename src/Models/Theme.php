<?php

declare(strict_types=1);

namespace Piranha\Grid\Models;

use Illuminate\Support\Arr;
use Illuminate\View\FileViewFinder;
use InvalidArgumentException;
use Piranha\Grid\Models\Concerns\SerializesToArray;
use UnexpectedValueException;

use function array_key_exists;
use function array_keys;
use function array_map;
use function array_reverse;
use function array_search;
use function array_slice;
use function file_exists;
use function rtrim;

final class Theme
{
    use SerializesToArray;

    public readonly string $name;

    /**
     * @var array<string, string>
     */
    private static array $availableThemes = [];

    /**
     * @var array<string, string>
     */
    private static array $additionalThemes = [];

    private static ?string $defaultTheme = null;

    private static ?string $activeTheme = null;

    public function __construct(?string $name = null)
    {
        if (count(self::$availableThemes) === 0) {
            throw new UnexpectedValueException('No themes have been added.');
        }

        $this->name = $name ?? self::$defaultTheme ?? $this->getLastTheme();

        if (
            !array_key_exists($this->name, self::$availableThemes)
            && !array_key_exists($this->name, self::$additionalThemes)
        ) {
            throw new InvalidArgumentException("Theme '{$this->name}' is not recognized.");
        }
    }

    public static function activate(FileViewFinder $finder, ?string $name = null): void
    {
        if ($name === self::$activeTheme) {
            return;
        }

        $finder->replaceNamespace('piranha-grid.theme', self::stackFor($name));
        $finder->flush();

        self::$activeTheme = $name;
    }

    public static function addTheme(string $name, string $path, bool $additional = false): void
    {
        if (!file_exists($path)) {
            throw new InvalidArgumentException("Theme path '{$path}' does not exist.");
        }

        if ($additional) {
            self::$additionalThemes[$name] = rtrim($path, characters: '/');

            return;
        }

        self::$availableThemes[$name] = rtrim($path, characters: '/');
    }

    public static function resetActive(): void
    {
        self::$activeTheme = null;
    }

    public static function setDefaultTheme(string $name): void
    {
        if (!array_key_exists($name, self::$availableThemes)) {
            throw new InvalidArgumentException("Theme '{$name}' is not recognized.");
        }

        self::$defaultTheme = $name;
    }

    /**
     * @return list<string>
     */
    public static function stackFor(?string $name = null): array
    {
        $name = new self($name)->name;

        if (array_key_exists($name, self::$additionalThemes)) {
            return [self::$additionalThemes[$name], ...self::stackFor()];
        }

        $ordered = array_reverse(array_keys(self::$availableThemes));

        $index = array_search($name, $ordered, strict: true);

        $stack = array_slice($ordered, $index === false ? 0 : $index);

        // @mago-expect analysis:possibly-undefined-string-array-index $stack is of $availableThemes
        // @mago-expect analysis:invalid-return-statement false positive
        // @mago-expect analysis:nullable-return-statement false positive
        return array_map(static fn (string $theme): string => self::$availableThemes[$theme], $stack);
    }

    public function getPath(): string
    {
        return (
            self::$availableThemes[$this->name]
            ?? self::$additionalThemes[$this->name]
            ?? throw new InvalidArgumentException("Theme '{$this->name}' is not recognized.")
        );
    }

    private function getLastTheme(): string
    {
        $last = Arr::last(array_keys(self::$availableThemes));

        if ($last === null) {
            throw new UnexpectedValueException('No themes have been added.');
        }

        return $last;
    }
}
