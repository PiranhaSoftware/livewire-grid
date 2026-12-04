<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Contracts;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * @api
 */
interface BuildsQuery
{
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void;
}
