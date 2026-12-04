<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Closure;
use Piranha\Grid\Livewire\Component;

abstract class GridHarness extends Component
{
    public static ?Closure $configureUsing = null;

    public static ?Closure $datasetUsing = null;

    public static ?Closure $optionsUsing = null;

    public static function resetHarness(): void
    {
        self::$configureUsing = null;
        self::$datasetUsing = null;
        self::$optionsUsing = null;
    }

    protected function configure(): void
    {
        if (self::$configureUsing !== null) {
            self::$configureUsing->call($this);
        }
    }

    protected function dataset(): iterable
    {
        if (self::$datasetUsing === null) {
            return [];
        }

        return self::$datasetUsing->call($this);
    }

    /**
     * @return array<string, string>
     */
    protected function teamOptions(): array
    {
        return self::$optionsUsing === null ? [] : self::$optionsUsing->call($this);
    }
}
