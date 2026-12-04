<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Piranha\Grid\Livewire\Component;
use Piranha\Grid\Livewire\Concerns\Features\HasActions;
use Piranha\Grid\Livewire\Concerns\Features\HasAdvancedFiltering;
use Piranha\Grid\Livewire\Concerns\Features\HasSearch;
use Piranha\Grid\Livewire\Concerns\Features\HasSorting;
use Piranha\Grid\Livewire\Concerns\Features\HasToolbar;
use Workbench\App\Livewire\Concerns\DefinesDemoGrid;
use Workbench\App\Models\DemoUser;
use Workbench\App\Support\DemoDatabase;

use function array_fill;
use function count;
use function implode;
use function is_array;

final class DatabaseGrid extends Component
{
    use DefinesDemoGrid {
        configure as configureDemo;
    }
    use HasActions;
    use HasAdvancedFiltering;
    use HasSearch;
    use HasSorting;
    use HasToolbar;

    protected function configure(): void
    {
        $this->configureDemo();

        $this
            ->getColumns()
            ->get('roles')
            ?->filter?->using(static function (
                EloquentBuilder|QueryBuilder $query,
                string $field,
                string $operator,
                mixed $value,
            ): void {
                $selected = is_array($value) ? $value : [$value];

                if ($selected === []) {
                    return;
                }

                // roles is a JSON array, so we'll look for any selected role in it
                $placeholders = implode(', ', array_fill(0, count($selected), '?'));
                $not = $operator === 'not_in' ? 'not ' : '';

                $query->whereRaw(
                    "{$not}exists (select 1 from json_each({$field}) where json_each.value in ({$placeholders}))",
                    $selected,
                );
            });

        $this->multiSort();
        $this->defaultSorts(['city' => 'asc', 'name' => 'asc']);
    }

    protected function dataset(): iterable
    {
        DemoDatabase::ensure();

        $query = DemoUser::query();

        if (($search = $this->getSearch()) !== null) {
            $query->where(
                static fn (EloquentBuilder $query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"),
            );
        }

        $this->applyQueryFilters($query);

        if ($this->hasSorts()) {
            $this->applyOrderBy($query);
        }

        return $query->paginate(self::PER_PAGE, page: $this->getPage());
    }
}

