<?php

declare(strict_types=1);

namespace Piranha\Grid\Models;

use Closure;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use InvalidArgumentException;
use Piranha\Grid\Filters\Contracts\AcceptsParams;
use Piranha\Grid\Filters\Contracts\Filterable;
use Piranha\Grid\Filters\Exceptions\ParametersNotAcceptedException;
use Piranha\Grid\Filters\TextFilter;
use Piranha\Grid\Models\Concerns\HasStyles;
use Piranha\Grid\Models\Concerns\Renderable;
use Piranha\Grid\Models\Concerns\SerializesToArray;

use function app;
use function array_diff;
use function array_flip;
use function array_intersect_key;
use function array_key_exists;
use function array_keys;
use function array_values;
use function implode;
use function is_string;

final class Filter
{
    use HasStyles;
    use Renderable;
    use SerializesToArray;

    /**
     * @var array<string, string>
     */
    public array $operators = [];

    /**
     * @var array<string, string>
     */
    public array $options = [];

    public ?string $optionsMethod = null;

    public ?string $defaultOperator = null;

    /**
     * @var array<string, Closure(mixed, string, mixed): mixed>
     */
    public array $operatorHandlers = [];

    /**
     * @var array<string, mixed>
     */
    public array $params = [];

    /**
     * @var (Closure(EloquentBuilder|QueryBuilder, string, string, mixed): void)|null
     */
    public ?Closure $queryCallback = null;

    public ?string $column = null;

    public ?string $relationColumn = null;

    public ?string $relation = null;

    /**
     * @var array<string, class-string<Filterable>>
     */
    private static array $availableTypes = [
        'text' => TextFilter::class,
    ];

    public function __construct(
        public readonly string $label,
        public readonly string $type = 'text',
    ) {
        if (!array_key_exists($type, self::$availableTypes)) {
            throw new InvalidArgumentException("Filter type '{$type}' is not recognized.");
        }

        $this->applyDefaultOperators();
    }

    /**
     * @param class-string<Filterable> $class
     */
    public static function addType(string $name, string $class): void
    {
        self::$availableTypes[$name] = $class;
    }

    public static function isFilterableType(string $type): bool
    {
        return array_key_exists($type, self::$availableTypes);
    }

    /**
     * @return array<string, mixed>
     */
    public function constraints(): array
    {
        $handler = $this->handler();

        return $handler instanceof AcceptsParams ? $handler->constraints() : [];
    }

    public function defaultOperator(string $name): self
    {
        if (!array_key_exists($name, $this->operators)) {
            throw new InvalidArgumentException(
                "Operator '{$name}' is not available on this filter. Available: "
                . implode(', ', array_keys($this->operators))
                . '.',
            );
        }

        $this->defaultOperator = $name;

        return $this;
    }

    public function getViewPath(): string
    {
        return $this->view ?? $this->handler()->view();
    }

    public function handler(): Filterable
    {
        $class = self::$availableTypes[$this->type] ?? null;

        if ($class === null) {
            throw new InvalidArgumentException("Filter type '{$this->type}' is not recognized.");
        }

        $handler = app()->make($class);

        // @mago-expect analysis:impossible-condition
        if (!$handler instanceof Filterable) {
            throw new InvalidArgumentException("Filter type '{$class}' must implement " . Filterable::class . '.');
        }

        if ($this->params === []) {
            return $handler;
        }

        if (!$handler instanceof AcceptsParams) {
            throw new ParametersNotAcceptedException($this->params, $this->type);
        }

        return $handler->withParams($this->params);
    }

    /**
     * Alias the column differently to the field name.
     */
    public function on(string $column): self
    {
        $this->column = $column;

        return $this;
    }

    public function onlyOperators(string ...$names): self
    {
        $unknown = array_values(array_diff($names, array_keys($this->operators)));

        if ($names === [] || $unknown !== []) {
            throw new InvalidArgumentException(
                $names === []
                    ? 'At least one operator must be given.'
                    : "Operator '{$unknown[0]}' is not available on this filter. Available: "
                    . implode(', ', array_keys($this->operators))
                    . '.',
            );
        }

        $this->operators = array_intersect_key($this->operators, array_flip($names));

        if ($this->defaultOperator !== null && !array_key_exists($this->defaultOperator, $this->operators)) {
            $this->defaultOperator = null;
        }

        return $this;
    }

    /**
     * Override an operator.
     *
     * @param (Closure(mixed, string, mixed): mixed)|null $handler
     */
    public function operator(string $name, string $label, ?Closure $handler = null): self
    {
        $this->operators[$name] = $label;

        if ($handler !== null) {
            $this->operatorHandlers[$name] = $handler;
        }

        return $this;
    }

    /**
     * @param array<string, string> $options value => label
     */
    public function options(array $options): self
    {
        $this->options = $options;
        $this->optionsMethod = null;

        return $this;
    }

    /**
     * Use a livewire method to provide options for this filter.
     */
    public function optionsFrom(string $method): self
    {
        $this->optionsMethod = $method;

        return $this;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function params(array $params): self
    {
        $this->params = [...$this->params, ...$params];

        // so that a bad param fails here
        $this->handler();

        return $this;
    }

    /**
     * Ensure the filter is applied through a relation when the column name does
     * not imply it should be.
     */
    public function throughRelation(string $relation, ?string $column = null): self
    {
        $this->relation = $relation;
        $this->relationColumn = $column;

        return $this;
    }

    /**
     * Override how this filter is applied to a query.
     *
     * @param (Closure(EloquentBuilder|QueryBuilder, string, string, mixed): void)|string $callback
     */
    public function using(Closure|string $callback): self
    {
        if (is_string($callback)) {
            $scope = $callback;

            $callback = static function (
                EloquentBuilder|QueryBuilder $query,
                string $field,
                string $operator,
                mixed $value,
            ) use ($scope): void {
                if (!$query instanceof EloquentBuilder) {
                    throw new InvalidArgumentException(
                        "The scope '{$scope}' can only be used on an Eloquent query, but {$field} was filtered on "
                        . $query::class
                        . '.',
                    );
                }

                if (!$query->hasNamedScope($scope)) {
                    throw new InvalidArgumentException(
                        "The scope '{$scope}' does not exist on " . $query->getModel()::class . '.',
                    );
                }

                // @mago-expect analysis:string-member-selector
                $query->{$scope}($operator, $value);
            };
        }

        $this->queryCallback = $callback;

        return $this;
    }

    private function applyDefaultOperators(): void
    {
        $this->operators = $this->handler()->operators();
    }
}
