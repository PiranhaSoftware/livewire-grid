<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use function str_replace;

/**
 * @internal
 */
trait HandlesDotNotationFields
{
    /**
     * We need to remove dots from column fields to avoid conflicts with
     * Livewire's dot notations for nested properties.
     */
    private function removeDotNotation(string $field): string
    {
        return str_replace(search: '.', replace: '__dot__', subject: $field);
    }

    private function revertDotNotation(string $field): string
    {
        return str_replace(search: '__dot__', replace: '.', subject: $field);
    }
}
