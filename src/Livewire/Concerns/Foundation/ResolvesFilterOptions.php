<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use InvalidArgumentException;
use Piranha\Grid\Models\Filter;
use UnexpectedValueException;

use function is_array;
use function is_string;
use function method_exists;

/**
 * @internal
 */
trait ResolvesFilterOptions
{
    /**
     * @var array<string, mixed>
     */
    private array $_resolvedFilterOptions = [];

    final protected function withFilterOptions(Filter $filter): Filter
    {
        $method = $filter->optionsMethod;

        if ($method === null) {
            return $filter;
        }

        if (!method_exists($this, $method)) {
            throw new InvalidArgumentException(
                "The options method '{$method}' does not exist on " . static::class . '.',
            );
        }

        // @mago-expect analysis:string-member-selector
        $this->_resolvedFilterOptions[$method] ??= $this->{$method}();

        // @mago-expect analysis:mixed-assignment
        $options = $this->_resolvedFilterOptions[$method];

        $resolved = clone $filter;
        $resolved->options = $this->ensureValidOptions($options, $method);

        return $resolved;
    }

    /**
     * @return array<string, string>
     */
    private function ensureValidOptions(mixed $options, string $method): array
    {
        if (!is_array($options)) {
            throw new UnexpectedValueException(
                "The options method '{$method}' must return an array of value => label.",
            );
        }

        // @mago-expect analysis:mixed-assignment
        foreach ($options as $value => $label) {
            if (!is_string($value) || !is_string($label)) {
                throw new UnexpectedValueException(
                    "The options method '{$method}' must return an array of value => label.",
                );
            }
        }

        // @mago-expect analysis:less-specific-return-statement false positive
        return $options;
    }
}
