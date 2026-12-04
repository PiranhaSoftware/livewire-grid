<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use ArrayAccess;
use Closure;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use LogicException;
use Piranha\Grid\Contracts\GridArrayable;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Label;
use UnexpectedValueException;

use function array_is_list;
use function array_key_exists;
use function array_map;
use function array_shift;
use function collect;
use function compact;
use function data_get;
use function explode;
use function in_array;
use function is_array;
use function is_object;
use function method_exists;
use function sprintf;
use function str_contains;

/**
 * Required concern. Adds configurable grid columns.
 *
 * @internal
 *
 * @mixin Component
 *
 * @method string getTableName()
 * @method array<string, mixed> getViewData()
 */
trait HasColumns
{
    /**
     * @internal
     *
     * @var array<string, Column>
     */
    private array $_columns = [];

    final public function bootHasColumns(): void
    {
        if (!in_array(HasLabels::class, class_uses_recursive(static::class), strict: true)) {
            throw new LogicException(
                sprintf('%s must use %s to use %s.', static::class, HasLabels::class, __TRAIT__),
            );
        }
    }

    /**
     * @template TQuery of EloquentBuilder|QueryBuilder|Relation
     *
     * @param TQuery $query
     *
     * @return TQuery
     */
    final protected function applyEagerLoads(
        EloquentBuilder|QueryBuilder|Relation $query,
    ): EloquentBuilder|QueryBuilder|Relation {
        if ($query instanceof QueryBuilder) {
            return $query;
        }

        $model = $query instanceof Relation ? $query->getRelated() : $query->getModel();

        $relations = $this
            ->getColumns()
            ->map(static fn (Column $column): string => $column->field)
            ->filter(static fn (string $field): bool => str_contains($field, '.'))
            ->filter(static fn (string $field): bool => method_exists($model, Str::before($field, '.')))
            ->map(static fn (string $field): string => Str::beforeLast($field, '.'))
            ->unique()
            ->values()
            ->all();

        if ($relations !== []) {
            $query->with($relations);
        }

        return $query;
    }

    final protected function column(string $name, string|Label $label, string $type = 'text'): Column
    {
        return $this->_columns[$name] = new Column($name, $label, $type);
    }

    /**
     * @return Closure(Column): string
     */
    final protected function getColumnKeyGenerator(): Closure
    {
        return fn (Column $column): string => $this->getTableName() . '-' . $column->name;
    }

    /**
     * @return Closure(mixed, mixed, Column): View
     */
    final protected function getColumnRenderer(): Closure
    {
        // @mago-expect analysis:unused-parameter $row
        return fn (mixed $value, mixed $row, Column $column): View => view(
            $column->getViewPath(),
            [
                ...$column->viewData,
                ...$this->getViewData(),
                ...compact('row', 'column'),
                'value' => $this->protectFromRendering($value),
            ],
        );
    }

    /**
     * @return Collection<string, Column>
     */
    final protected function getColumns(): Collection
    {
        return collect($this->_columns);
    }

    /**
     * @return Closure(mixed, Column): mixed
     */
    final protected function getColumnTransformer(): Closure
    {
        return function (mixed $row, Column $column): mixed {
            // @mago-expect analysis:mixed-assignment
            $value = $this->getColumnValue($row, $column->field);

            if ($column->callback) {
                return ($column->callback)($value, $row, $column);
            }

            return $value;
        };
    }

    final protected function getColumnValue(mixed $row, string $field): mixed
    {
        if (!is_object($row) && !is_array($row)) {
            throw new UnexpectedValueException('Rows must be objects or arrays.');
        }

        $isModel = $row instanceof Model;

        if ($row instanceof GridArrayable) {
            $row = $row->toGridArray();
        } elseif ($isModel) {
            $row = $row->toArray();
        }

        if (is_array($row) || $row instanceof ArrayAccess) {
            // @mago-expect analysis:mixed-assignment
            $value = Arr::get($row, $field);

            if ($value === null && is_array($row) && str_contains($field, '.')) {
                return $this->pluckThroughLists($row, explode('.', $field), emptyListAsEmpty: $isModel);
            }

            return $value;
        }

        return data_get($row, $field);
    }

    /**
     * @return Closure(mixed, mixed, Column): bool
     */
    final protected function getShouldRenderHelper(): Closure
    {
        return $this->shouldRender(...);
    }

    /**
     * @return Collection<string, Column>
     */
    final protected function getSortableColumns(): Collection
    {
        return array_filter($this->_columns, static fn (Column $column) => $column->sortable) |> collect(...);
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasColumns(): array
    {
        return [
            'name' => 'columns',
            'provides' => [
                'columns' => 'getColumns',
                'transformColumn' => 'getColumnTransformer',
                'renderColumn' => 'getColumnRenderer',
                'columnKey' => 'getColumnKeyGenerator',
                'shouldRenderColumn' => 'getShouldRenderHelper',
                'noValue' => 'noValue',
            ],
        ];
    }

    /**
     * If the column will not be rendered, this value will be displayed.
     */
    protected function noValue(): string
    {
        return '-';
    }

    /**
     * Determine if the column should be rendered for the given value.
     *
     * @mago-expect analysis:unused-parameter $row
     */
    protected function shouldRender(mixed $value, mixed $row, Column $column): bool
    {
        return $column->renderEmpty || !in_array($value, ['', null], strict: true);
    }

    /**
     * @param list<string> $segments
     */
    private function pluckThroughLists(mixed $value, array $segments, bool $emptyListAsEmpty): mixed
    {
        if ($segments === []) {
            return $value;
        }

        if (!is_array($value)) {
            return null;
        }

        if (array_is_list($value)) {
            if ($value === []) {
                return $emptyListAsEmpty ? [] : null;
            }

            return array_map(
                fn (mixed $item): mixed => $this->pluckThroughLists($item, $segments, $emptyListAsEmpty),
                $value,
            );
        }

        $segment = array_shift($segments);

        if (!array_key_exists($segment, $value)) {
            return null;
        }

        return $this->pluckThroughLists($value[$segment], $segments, $emptyListAsEmpty);
    }

    /**
     * @internal
     */
    private function protectFromRendering(mixed $value): mixed
    {
        return $value instanceof Renderable ? new HtmlString($value->render()) : $value;
    }
}
