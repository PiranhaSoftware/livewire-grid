<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters;

use Closure;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Override;
use Piranha\Grid\Filters\Concerns\ChecksOperators;
use Piranha\Grid\Filters\Concerns\ConvertsToString;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\Filterable;
use Piranha\Grid\Filters\Contracts\MatchesValue;
use Piranha\Grid\Filters\Contracts\NegatesOperators;

use function __;
use function array_any;
use function in_array;
use function is_array;
use function is_scalar;

final class MultiSelectFilter implements BuildsQuery, Filterable, MatchesValue, NegatesOperators
{
    use ChecksOperators;
    use ConvertsToString;

    #[Override]
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $this->checkOperator($operator);

        $selected = $this->toStringList($value);

        if ($selected === []) {
            return;
        }

        if ($operator === 'in') {
            $query->whereIn($field, $selected);

            return;
        }

        $query->where(
            static fn (EloquentBuilder|QueryBuilder $q) => $q
                ->whereNotIn($field, $selected)
                ->orWhereNull($field),
        );
    }

    #[Override]
    public function emptyValue(): mixed
    {
        return [];
    }

    #[Override]
    public function filterName(): string
    {
        return 'multiselect';
    }

    #[Override]
    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        $this->checkOperator($operator);

        $selected = $this->toStringList($expected);

        if ($selected === []) {
            return false;
        }

        $actual = $this->toStringList(is_array($value) ? $value : [$value]);

        $overlaps = array_any($actual, static fn (string $item): bool => in_array($item, $selected, strict: true));

        return $operator === 'in' ? $overlaps : !$overlaps;
    }

    #[Override]
    public function negatedOperators(): array
    {
        return ['not_in' => 'in'];
    }

    #[Override]
    public function normalise(string $operator, mixed $value): mixed
    {
        if (!is_array($value)) {
            $value = [$value];
        }

        $selected = $this->toStringList($value);

        return $selected === [] ? null : $selected;
    }

    #[Override]
    public function operators(): array
    {
        // @mago-expect analysis:invalid-return-statement __ returns string|array, but we know it's a string here
        return [
            'in' => __('Is any of'),
            'not_in' => __('Is none of'),
        ];
    }

    #[Override]
    public function rules(): array
    {
        return [
            '' => ['nullable', 'array'],
            '*' => [
                // @mago-expect analysis:unused-parameter $attribute
                static function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value !== null && !is_scalar($value)) {
                        $fail('The :attribute field must be a list of values.');
                    }
                },
            ],
        ];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.multiselect';
    }
}
