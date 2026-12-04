<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Override;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\MatchesValue;
use Piranha\Grid\Filters\StringFilter;

use function is_int;

final class ParityFilter extends StringFilter implements BuildsQuery, MatchesValue
{
    #[Override]
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $base = $query instanceof EloquentBuilder ? $query->getQuery() : $query;

        $query->whereRaw($base->getGrammar()->wrap($field) . ' % 2 = ?', [$value === 'even' ? 0 : 1]);
    }

    #[Override]
    public function filterName(): string
    {
        return 'parity';
    }

    #[Override]
    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        if (!is_int($value)) {
            return false;
        }

        return $expected === 'even' ? ($value % 2) === 0 : ($value % 2) !== 0;
    }

    #[Override]
    public function normalise(string $operator, mixed $value): mixed
    {
        return $value === 'even' || $value === 'odd' ? $value : null;
    }

    #[Override]
    public function operators(): array
    {
        return ['is' => 'Is'];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.text';
    }
}
