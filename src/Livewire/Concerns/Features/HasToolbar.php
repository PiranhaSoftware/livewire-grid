<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Closure;
use Illuminate\Contracts\View\View;
use Piranha\Grid\Livewire\Component;
use UnexpectedValueException;

use function is_string;
use function method_exists;
use function view;

/**
 * Adds a basic toolbar to the grid. It's required for search and recommended
 * for filtering.
 *
 * @api
 *
 * @mixin Component
 *
 * @method array<string, mixed> getViewData()
 */
trait HasToolbar
{
    /**
     * @internal
     */
    private ?string $_toolbarComponent = null;

    /**
     * @internal
     *
     * @var (Closure(): array<string, mixed>)|null
     */
    private ?Closure $_toolbarData = null;

    /**
     * @return Closure(): (View|string)
     */
    final protected function getToolbarRenderer(): Closure
    {
        return function () {
            $data = $this->getViewData();

            if ($this->_toolbarData !== null) {
                $data += ($this->_toolbarData)();
            }

            if ($this->_toolbarComponent !== null) {
                return view($this->_toolbarComponent, $data);
            }

            if (method_exists($this, 'renderToolbar')) {
                // @mago-expect analysis:mixed-assignment
                $view = $this->renderToolbar($data);

                if (!is_string($view) && !$view instanceof View) {
                    throw new UnexpectedValueException(
                        'The renderToolbar method must return a string or an instance of Illuminate\Contracts\View\View.',
                    );
                }

                return $view;
            }

            return view('piranha-grid.theme::toolbar', $data);
        };
    }

    final protected function hasToolbarComponent(): bool
    {
        return $this->_toolbarComponent !== null;
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasToolbar(): array
    {
        return [
            'name' => 'toolbar',
            'provides' => [
                'renderToolbar' => 'getToolbarRenderer',
            ],
        ];
    }

    /**
     * @param (Closure(): array<string, mixed>)|null $data
     */
    final protected function toolbarComponent(string $component, ?Closure $data = null): self
    {
        $this->_toolbarComponent = $component;
        $this->_toolbarData = $data;

        return $this;
    }
}
