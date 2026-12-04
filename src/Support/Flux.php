<?php

declare(strict_types=1);

namespace Piranha\Grid\Support;

use Illuminate\Support\Facades\Blade;

use function file_exists;
use function is_array;
use function is_string;
use function rtrim;

/**
 * @internal
 */
final class Flux
{
    private static ?bool $listbox = null;

    public static function hasListbox(): bool
    {
        return self::$listbox ??= self::detectListbox();
    }

    public static function reset(): void
    {
        self::$listbox = null;
    }

    private static function detectListbox(): bool
    {
        // @mago-expect analysis:mixed-assignment
        foreach (Blade::getAnonymousComponentPaths() as $registered) {
            if (!is_array($registered) || ($registered['prefix'] ?? null) !== 'flux') {
                continue;
            }

            // @mago-expect analysis:mixed-assignment
            $path = $registered['path'] ?? null;

            if (is_string($path) && file_exists(rtrim($path, characters: '/') . '/select/variants/listbox.blade.php')) {
                return true;
            }
        }

        return false;
    }
}
