<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters;

use Override;
use Piranha\Grid\Filters\Contracts\Filterable;

use function is_string;

/**
 * @api
 */
abstract class StringFilter implements Filterable
{
    #[Override]
    public function emptyValue(): mixed
    {
        return '';
    }

    #[Override]
    public function normalise(string $operator, mixed $value): mixed
    {
        if (!is_string($value) || $value === '') {
            return null;
        }

        return $value;
    }

    #[Override]
    public function rules(): array
    {
        return ['' => ['nullable', 'string']];
    }
}
