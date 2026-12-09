<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use Illuminate\Contracts\View\View;
use Illuminate\Support\MessageBag;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Support\GridToasts;

use function array_keys;
use function array_unique;
use function array_values;
use function compact;
use function str_starts_with;
use function view;

/**
 * @internal
 */
trait RendersFilterErrors
{
    use HandlesDotNotationFields;

    /**
     * @return MessageBag
     */
    abstract public function getErrorBag();

    /**
     * @return array<string, mixed>
     */
    abstract protected function getViewData(): array;

    final protected function hasFilterErrors(string $fieldKey, ?int $i = null): bool
    {
        $prefix = 'filters.' . $fieldKey . ($i !== null ? '.' . $i : '');

        foreach (array_keys($this->getErrorBag()->toArray()) as $key) {
            if ($key === $prefix || str_starts_with($key, $prefix . '.')) {
                return true;
            }
        }

        return false;
    }

    final protected function renderFilterErrors(Column $column, ?int $i = null): View|string
    {
        $filter = $column->filter;

        $prefix = 'filters.' . $this->removeDotNotation($column->field) . ($i !== null ? '.' . $i : '');

        $messages = [];

        /** @var array<string, array<int, string>> $errorBag */
        $errorBag = $this->getErrorBag()->toArray();

        foreach ($errorBag as $key => $errors) {
            if (!($key === $prefix || str_starts_with($key, $prefix . '.'))) {
                continue;
            }

            $messages = [...$messages, ...$errors];
        }

        $messages = array_unique($messages) |> array_values(...);

        if ($messages === [] || GridToasts::hidesInlineErrors()) {
            return '';
        }

        return view('piranha-grid.theme::filters.errors', [
            ...$this->getViewData(),
            ...compact('filter', 'column', 'i'),
            'messages' => $messages,
        ]);
    }
}
