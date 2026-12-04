<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use InvalidArgumentException;
use Override;
use Piranha\Grid\Filters\Concerns\AcceptsParameters;
use Piranha\Grid\Filters\Concerns\ChecksOperators;
use Piranha\Grid\Filters\Concerns\ConvertsToString;
use Piranha\Grid\Filters\Contracts\AcceptsParams;
use Piranha\Grid\Filters\Contracts\BuildsQuery;
use Piranha\Grid\Filters\Contracts\MatchesValue;

use function __;
use function ctype_digit;
use function is_int;
use function is_string;
use function mb_strtolower;
use function str_contains;
use function str_ends_with;
use function str_replace;
use function str_starts_with;

final class TextFilter extends StringFilter implements AcceptsParams, BuildsQuery, MatchesValue
{
    use AcceptsParameters;
    use ChecksOperators;
    use ConvertsToString;

    #[Override]
    public function apply(EloquentBuilder|QueryBuilder $query, string $field, string $operator, mixed $value): void
    {
        $this->checkOperator($operator);

        $value = $this->toNullableString($value);

        if ($value === null) {
            $query->whereRaw('1 = 0');

            return;
        }

        if ($operator === 'equals') {
            $query->where($field, '=', $value);

            return;
        }

        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);

        $pattern = match ($operator) {
            'starts_with' => "{$escaped}%",
            'ends_with' => "%{$escaped}",
            default => "%{$escaped}%",
        };

        $base = $query instanceof EloquentBuilder ? $query->getQuery() : $query;

        // @mago-expect analysis:possibly-invalid-argument
        // @mago-expect analysis:possibly-invalid-argument not a literal-string
        $query->whereRaw($base->getGrammar()->wrap($field) . " like ? escape '!'", [$pattern]);
    }

    /**
     * @return array{min: ?int, max: ?int}
     */
    #[Override]
    public function constraints(): array
    {
        return [
            'min' => $this->resolveLimit($this->param('min')),
            'max' => $this->resolveLimit($this->param('max')),
        ];
    }

    #[Override]
    public function filterName(): string
    {
        return 'text';
    }

    #[Override]
    public function matches(mixed $value, string $operator, mixed $expected): bool
    {
        $this->checkOperator($operator);

        $value = $this->toNullableString($value);
        $expected = $this->toNullableString($expected);

        if ($value === null || $expected === null) {
            return false;
        }

        $value = mb_strtolower($value);
        $expected = mb_strtolower($expected);

        return match ($operator) {
            'equals' => $value === $expected,
            'starts_with' => str_starts_with($value, $expected),
            'ends_with' => str_ends_with($value, $expected),
            default => str_contains($value, $expected),
        };
    }

    #[Override]
    public function operators(): array
    {
        // @mago-expect analysis:invalid-return-statement __ returns string|array, but we know it's a string here
        return [
            'contains' => __('Contains'),
            'equals' => __('Equals'),
            'starts_with' => __('Starts With'),
            'ends_with' => __('Ends With'),
        ];
    }

    #[Override]
    public function rules(): array
    {
        $constraints = $this->constraints();

        $text = ['nullable', 'string'];

        if ($constraints['min'] !== null) {
            $text[] = 'min:' . $constraints['min'];
        }

        if ($constraints['max'] !== null) {
            $text[] = 'max:' . $constraints['max'];
        }

        return ['' => $text];
    }

    #[Override]
    public function view(): string
    {
        return 'piranha-grid.theme::filters.text';
    }

    /**
     * @param array<string, mixed> $params
     */
    #[Override]
    protected function checkParams(array $params): void
    {
        $min = $this->resolveLimit($params['min'] ?? null);
        $max = $this->resolveLimit($params['max'] ?? null);

        if ($min !== null && $max !== null && $min > $max) {
            throw new InvalidArgumentException(
                "The text filter's 'min' parameter must not be greater than its 'max' parameter.",
            );
        }
    }

    /**
     * @return list<string>
     */
    #[Override]
    protected function paramNames(): array
    {
        return ['min', 'max'];
    }

    private function resolveLimit(mixed $limit): ?int
    {
        if (is_int($limit)) {
            return $limit;
        }

        if (is_string($limit) && ctype_digit($limit)) {
            return (int) $limit;
        }

        return null;
    }
}
