<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Features;

use Closure;
use Illuminate\Contracts\View\View;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Foundation\Themeable;
use Piranha\Grid\Models\Column;
use Piranha\Grid\Models\Label;

use function compact;

/**
 * Required concern. Adds customisable labels to the grid.
 *
 * @internal
 *
 * @mixin Component
 *
 * @method array<string, mixed> getViewData()
 */
trait HasLabels
{
    use Themeable;

    /**
     * @return Closure(Label, Column): View
     */
    final protected function getLabelRenderer(): Closure
    {
        // @mago-expect analysis:unused-parameter $column
        return fn (Label $label, Column $column): View => view(
            $label->getViewPath(),
            [
                ...$this->getViewData(),
                ...$label->viewData,
                ...compact('label', 'column'),
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    final protected function initHasLabels(): array
    {
        return [
            'name' => 'labels',
            'provides' => [
                'renderLabel' => 'getLabelRenderer',
            ],
        ];
    }

    final protected function label(string $text, string $type = 'text'): Label
    {
        return new Label($text, $type);
    }
}
