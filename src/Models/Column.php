<?php

declare(strict_types=1);

namespace Piranha\Grid\Models;

use Closure;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use InvalidArgumentException;
use Piranha\Grid\Models\Concerns\HasStyles;
use Piranha\Grid\Models\Concerns\Renderable;
use Piranha\Grid\Models\Concerns\SerializesToArray;

use function array_key_exists;
use function is_string;

final class Column
{
    use HasStyles;
    use Renderable;
    use SerializesToArray;

    /**
     * @var array<string, string>
     */
    private static array $availableTypes = [
        'text' => 'piranha-grid.theme::columns.text',
    ];

    public readonly Label $label;

    public string $field;

    public ?Filter $filter = null;

    public bool $sortable = false;

    /**
     * @var (Closure(EloquentBuilder|QueryBuilder|Relation, string): mixed)|string|null
     */
    public Closure|string|null $sortBy = null;

    /**
     * Key extractor used when sorting in-memory collections.
     *
     * @var (Closure(mixed): mixed)|null
     */
    public ?Closure $sortKey = null;

    public bool $sortCaseInsensitive = false;

    public bool $renderEmpty = false;

    /**
     * @var (Closure(mixed, mixed, self): mixed)|null
     */
    public ?Closure $callback = null;

    public function __construct(
        public readonly string $name,
        string|Label $label,
        public readonly string $type = 'text',
    ) {
        if (!array_key_exists($type, self::$availableTypes)) {
            throw new InvalidArgumentException("Column type '{$type}' is not recognized.");
        }

        $this->field($name);

        $this->label = is_string($label) ? new Label($label, 'text') : $label;
    }

    public function field(string $name): self
    {
        $this->field = $name;

        return $this;
    }

    public function filter(?string $label = null, ?string $type = null): Filter
    {
        if ($type === null && Filter::isFilterableType($this->type)) {
            $type = $this->type;
        }

        return $this->filter = new Filter($label ?? $this->label->text, $type ?? 'text');
    }

    public function renderEmpty(): self
    {
        $this->renderEmpty = true;

        return $this;
    }

    /**
     * @param (Closure(EloquentBuilder|QueryBuilder|Relation, string): mixed)|string|null
     */
    public function sortable(Closure|string|null $by = null): self
    {
        $this->sortable = true;
        $this->sortBy = $by;

        return $this;
    }

    /**
     * Sets the key used when sorting in-memory collections.
     *
     * @param (Closure(mixed): mixed)|null $key receives the row, returns the value to compare
     */
    public function sortKey(?Closure $key = null, bool $caseInsensitive = false): self
    {
        $this->sortable = true;
        $this->sortKey = $key;
        $this->sortCaseInsensitive = $caseInsensitive;

        return $this;
    }

    /**
     * @param Closure(mixed, mixed, self): mixed $callback
     */
    public function transform(Closure $callback): self
    {
        $this->callback = $callback;

        return $this;
    }
}
