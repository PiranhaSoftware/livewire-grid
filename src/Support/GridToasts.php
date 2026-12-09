<?php

declare(strict_types=1);

namespace Piranha\Grid\Support;

use Illuminate\Support\Facades\Config;

use function function_exists;

/**
 * @internal
 */
final class GridToasts
{
    public static function enabled(): bool
    {
        return (
            Config::boolean('piranha-grid.toast_errors', default: true)
            && function_exists('toast')
            && Config::has('piranha-toast.types.error')
        );
    }

    public static function hidesInlineErrors(): bool
    {
        return self::enabled() && Config::boolean('piranha-grid.toast_hides_errors', default: false);
    }
}
