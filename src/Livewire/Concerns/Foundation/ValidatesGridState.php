<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Str;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Support\GridToasts;

use function array_keys;
use function array_map;
use function array_search;
use function array_slice;
use function array_unique;
use function array_values;
use function end;
use function explode;
use function in_array;
use function str_replace;

/**
 * Required for concerns that need to show validation errors to a user. Without
 * this, all validation errors will be considered invalid grid state and result
 * in a 422 response.
 *
 * @api
 */
trait ValidatesGridState
{
    /**
     * @internal
     */
    private bool $_gridUpdatesChecked = false;

    /**
     * @internal
     *
     * @var list<string>|null
     */
    private ?array $_gridPropertiesCache = null;

    /**
     * @internal
     *
     * @var list<Closure>
     */
    private array $_recoverableGridErrorCallback = [];

    /**
     * @param string $event
     * @param mixed ...$params
     */
    abstract public function dispatch($event, ...$params);

    /**
     * @return MessageBag
     */
    abstract public function getErrorBag();

    abstract public function resetPage();

    abstract public function setErrorBag(MessageBag $errors);

    /**
     * @mago-expect analysis:unused-parameter $value
     */
    final public function updatedValidatesGridState(string $path, mixed $value): void
    {
        if ($this->_gridUpdatesChecked || !in_array(Str::before($path, '.'), $this->gridProperties(), strict: true)) {
            return;
        }

        $this->_gridUpdatesChecked = true;

        $this->validateDatatable();
        $this->resetPage();
    }

    abstract protected function checkDatatable(): MessageBag;

    /**
     * @return Collection<string, Column>
     */
    abstract protected function getColumns(): Collection;

    /**
     * @return array<string, mixed>
     */
    abstract protected function getValidationRules(): array;

    abstract protected function initConcernConfig(): void;

    abstract protected function validateDatatable(): MessageBag;

    /**
     * Rename grid error messages to do away with ugly dots.
     *
     * @return array<string, string>
     */
    protected function getValidationAttributes(): array
    {
        $attributes = [];

        foreach ($this->getColumns()->where('filter', '!==', null) as $column) {
            $key = str_replace('.', replace: '__dot__', subject: $column->field);
            $label = $column->label->text;

            foreach ($this->getValidationRules() as $rule => $_) {
                $segments = explode('.', $rule);

                if ($segments[0] !== 'filters' || !in_array($key, $segments, strict: true)) {
                    continue;
                }

                // everything after the column key and any row wildcard
                $rest = array_slice($segments, (int) array_search($key, $segments, strict: true) + 1);

                if (($rest[0] ?? null) === '*') {
                    array_shift($rest);
                }

                $last = $rest === [] ? null : end($rest);

                $attributes[$rule] =
                    $last === null || $last === 'value'
                        ? $label
                        : $label . ' ' . str_replace('_', replace: ' ', subject: $last);
            }
        }

        /** @var array<string, string> $parentAttributes */
        $parentAttributes = parent::getValidationAttributes();

        return [...$attributes, ...$parentAttributes];
    }

    protected function isRecoverableGridError(string $key): bool
    {
        foreach ($this->_recoverableGridErrorCallback as $callback) {
            if ($callback($key) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param Closure(string): bool $callback
     */
    final protected function setRecoverableCallback(Closure $callback): void
    {
        $this->_recoverableGridErrorCallback[] = $callback;
    }

    protected function syncGridErrors(MessageBag $errors): void
    {
        /** @var array<string, list<string>> $current */
        $current = $this->getErrorBag()->toArray();

        /** @var array<string, list<string>> $grid */
        $grid = $errors->toArray();

        $this->setErrorBag(new MessageBag([...$this->errorsOutsideGrid($current), ...$grid]));

        $this->toastGridErrors($current, $grid);
    }

    /**
     * Errors that did not originate from grid controlled validation.
     *
     * @internal
     *
     * @param array<string, list<string>> $errors
     *
     * @return array<string, list<string>>
     */
    private function errorsOutsideGrid(array $errors): array
    {
        $properties = $this->gridProperties();
        $outside = [];

        foreach ($errors as $key => $messages) {
            if (in_array(Str::before($key, '.'), $properties, strict: true)) {
                continue;
            }

            $outside[$key] = $messages;
        }

        return $outside;
    }

    /**
     * @internal
     *
     * @return list<string>
     */
    private function gridProperties(): array
    {
        if ($this->_gridPropertiesCache !== null) {
            return $this->_gridPropertiesCache;
        }

        $this->initConcernConfig();

        $this->_gridPropertiesCache = array_values(array_unique(array_map(
            static fn (string $key): string => Str::before($key, '.'),
            array_keys($this->getValidationRules()),
        )));

        return $this->_gridPropertiesCache;
    }

    /**
     * Toast newly raised grid errors when piranha toast in installed.
     *
     * @internal
     *
     * @param array<string, list<string>> $current
     * @param array<string, list<string>> $grid
     */
    private function toastGridErrors(array $current, array $grid): void
    {
        if ($grid === [] || !GridToasts::enabled()) {
            return;
        }

        $toasted = false;

        foreach ($grid as $key => $messages) {
            foreach ($messages as $message) {
                if (in_array($message, $current[$key] ?? [], strict: true)) {
                    continue;
                }

                toast()->error($message);
                $toasted = true;
            }
        }

        if ($toasted) {
            $this->dispatch('piranha-toast', toasts: toast()->rack()->pull());
        }
    }
}
