<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Closure;
use Illuminate\Contracts\View\View;
use LogicException;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Label;
use UnexpectedValueException;

use function class_uses_recursive;
use function compact;
use function in_array;
use function is_string;
use function method_exists;
use function sprintf;
use function view;

/**
 * Adds a custom actions column to the grid.
 *
 * @api
 *
 * @mixin Component
 *
 * @method array<string, mixed> getViewData()
 * @method Column column(string $name, string|Label $label, string $type = 'text') see HasColumns
 * @method Label label(string $text, string $type = 'text') see HasLabels
 */
trait HasActions
{
    /*
     * @internal
     */
    private ?string $_actionsComponent = null;

    /**
     * @internal
     *
     * @var (Closure(mixed, Column): array<string, mixed>)|null
     */
    private ?Closure $_actionsData = null;

    final public function actionsColumn(?Label $label = null): Column
    {
        return $this
            ->column(
                name: '__actions',
                label: $label ?? $this
                    // @mago-expect analysis:possibly-invalid-argument __ return string|array
                    ->label(__('Actions'))
                    ->view('piranha-grid.theme::labels.actions')
                    ->class('actions w-px'),
                type: 'actions',
            )
            ->class('actions')
            ->renderEmpty();
    }

    final public function bootHasActions(): void
    {
        foreach ([HasColumns::class, HasLabels::class] as $dep) {
            if (!in_array($dep, class_uses_recursive(static::class), strict: true)) {
                throw new LogicException(
                    sprintf('%s must use %s to use %s.', static::class, $dep, __TRAIT__),
                );
            }
        }
    }

    /**
     * @param (Closure(mixed, Column): array<string, mixed>)|null $data
     */
    final protected function actionsComponent(string $component, ?Closure $data = null): self
    {
        $this->_actionsComponent = $component;
        $this->_actionsData = $data;

        return $this;
    }

    /**
     * @return Closure(mixed, Column): (View|string)
     */
    final protected function getActionsRenderer(): Closure
    {
        return function (mixed $row, Column $column) {
            $data = [
                ...$this->getViewData(),
                ...compact('row', 'column'),
            ];

            if ($this->_actionsData !== null) {
                $data += ($this->_actionsData)($row, $column);
            }

            if ($this->_actionsComponent !== null) {
                return view($this->_actionsComponent, $data);
            }

            if (method_exists($this, 'renderActions')) {
                // @mago-expect analysis:mixed-assignment
                $view = $this->renderActions($data);

                if (!is_string($view) && !$view instanceof View) {
                    throw new UnexpectedValueException(
                        'The renderActions method must return a string or an instance of Illuminate\Contracts\View\View.',
                    );
                }

                return $view;
            }

            return '';
        };
    }

    final protected function hasActionsComponent(): bool
    {
        return $this->_actionsComponent !== null;
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasActions(): array
    {
        return [
            'name' => 'actions',
            'provides' => [
                'renderActions' => 'getActionsRenderer',
            ],
        ];
    }
}
