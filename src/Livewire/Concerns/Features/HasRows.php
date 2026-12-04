<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Models\Column;
use Stringable;
use UnexpectedValueException;

use function is_array;
use function is_object;
use function is_scalar;

/**
 * Required concern. Adds row key generation to the grid.
 *
 * @internal
 *
 * @mixin Component
 *
 * @method string getTableName()
 */
trait HasRows
{
    /**
     * @internal
     */
    private ?string $_rowKey = null;

    /**
     * @return Closure(mixed, ?Column): string
     */
    final protected function getRowKeyGenerator(): Closure
    {
        return function (mixed $row, ?Column $column = null): string {
            // @mago-expect analysis:mixed-assignment
            $key = $this->getRowKey($row);

            if ($column !== null) {
                return $this->getTableName() . '-' . $column->name . '-' . $key;
            }

            return $this->getTableName() . '-' . $key;
        };
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasRows(): array
    {
        return [
            'name' => 'rows',
            'provides' => [
                'rowKey' => 'getRowKeyGenerator',
            ],
        ];
    }

    final protected function rowKey(string $key): self
    {
        $this->_rowKey = $key;

        return $this;
    }

    private function getRowKey(mixed $row): string
    {
        if (!is_object($row) && !is_array($row)) {
            throw new UnexpectedValueException('Rows must be objects or arrays.');
        }

        if ($row instanceof Model && $this->_rowKey === null) {
            $key = $row->getKey();
        } else {
            $field = $this->_rowKey ?? 'id';

            // @mago-expect analysis:string-member-selector
            // @mago-expect analysis:mixed-assignment
            $key = is_array($row) ? $row[$field] ?? null : $row->{$field} ?? null;
        }

        if (!is_scalar($key) && !$key instanceof Stringable) {
            throw new UnexpectedValueException(
                "Could not determine the key of a row: '"
                . ($this->_rowKey ?? 'id')
                . "' is missing or not a scalar. "
                . 'Use rowKey() to choose another field.',
            );
        }

        return (string) $key;
    }
}
