<?php

declare(strict_types=1);

namespace Workbench\App\Livewire\Concerns;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Piranha\Grid\Livewire\Component;
use Workbench\App\Support\DemoData;

use function method_exists;

/**
 * @mixin Component
 */
trait DefinesDemoGrid
{
    private const int PER_PAGE = 8;

    protected function configure(): void
    {
        $filterable = method_exists($this, 'applyFilters');

        $id = $this
            ->column('id', 'ID')
            ->sortable();

        $name = $this
            ->column('name', 'Name')
            ->sortable();

        $email = $this
            ->column('email', 'Email', 'email')
            ->sortable();

        $status = $this
            ->column('status', 'Status', 'tags')
            ->sortable()
            ->transform(static fn (string $value): array => [
                [
                    'text' => Str::headline($value),
                    'class' => 'badge-sm',
                    'style' => match ($value) {
                        'active' => 'success',
                        'pending' => 'warning',
                        'suspended' => 'danger',
                        default => 'info',
                    },
                ],
            ]);

        $city = $this
            ->column('city', 'City')
            ->sortable();

        if ($filterable) {
            $name->filter('Name');
            $email->filter();
            $status
                ->filter(type: 'select')
                ->options([
                    'active' => 'Active',
                    'pending' => 'Pending',
                    'suspended' => 'Suspended',
                ]);
            $city->filter('City');
        }

        $this
            ->column('website', 'Website', 'link')
            ->transform(static fn (string $url): array => [
                'href' => $url,
                'text' => parse_url($url, PHP_URL_HOST),
                'target' => '_blank',
                'rel' => 'noopener',
            ]);

        $roles = $this
            ->column('roles', 'Roles', 'tags')
            ->transform(static fn (array $roles): array => array_map(
                static fn (string $role): array => [
                    'text' => Str::headline($role),
                    'class' => 'badge-sm',
                    // color is used by flux
                    'color' => match ($role) {
                        'admin' => 'red',
                        'editor' => 'amber',
                        'author' => 'blue',
                        'billing' => 'pink',
                        default => 'indigo',
                    },
                    // all other themes use style
                    'style' => match ($role) {
                        'admin' => 'primary',
                        'editor' => 'secondary',
                        'author' => 'accent',
                        'billing' => 'neutral',
                        default => 'ghost',
                    },
                ],
                $roles,
            ));

        if ($filterable) {
            $roles
                ->filter('Roles', 'multiselect')
                ->options([
                    'admin' => 'Admin',
                    'editor' => 'Editor',
                    'author' => 'Author',
                    'billing' => 'Billing',
                    'support' => 'Support',
                ]);
        }

        $score = $this
            ->column('score', 'Score', 'view')
            ->sortable()
            ->transform(static function (int $score): HtmlString {
                $theme = config('piranha-grid.theme');

                if ($theme === 'flux') {
                    return new HtmlString(
                        Blade::render('<flux:progress value="' . $score . '" max="100" title="' . $score . '%" />'),
                    );
                }

                if ($theme === 'flowbite') {
                    return new HtmlString(
                        '<div class="w-full bg-neutral-quaternary rounded-full h-2">
                            <div class="bg-brand h-2 rounded-full" style="width: '
                        . $score
                        . '%" title="'
                        . $score
                        . '%"></div>
                        </div>',
                    );
                }

                if ($theme === 'bootstrap') {
                    return new HtmlString(
                        '<div class="progress" title="'
                        . $score
                        . '%">
                            <div class="progress-bar" role="progressbar" style="width: '
                        . $score
                        . '%" aria-valuenow="'
                        . $score
                        . '" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>',
                    );
                }

                return new HtmlString(
                    '<progress class="progress" value="' . $score . '" max="100" title="' . $score . '%"></progress>',
                );
            });

        if ($filterable) {
            $score->filter('Score', 'number');
        }

        $verified = $this
            ->column('verified', 'Verified')
            ->sortable()
            ->transform(static fn (bool $verified): string => $verified ? 'Yes' : 'No');

        if ($filterable) {
            $verified->filter('Verified', 'boolean');
        }

        $this
            ->column('notes', 'Notes')
            ->sortable();

        $joined = $this
            ->column('joined', 'Joined', 'datetime')
            ->sortable();

        if ($filterable) {
            $joined->filter('Joined', 'date')->params(['max' => 'today']);
        }

        $shift = $this
            ->column('shift_start', 'Shift start')
            ->sortable();

        if ($filterable) {
            $shift->filter('Shift start', 'time');
        }

        //$this->column('joined_date', 'Date', 'datetime.date')->field('joined');
        //$this->column('joined_day', 'Day', 'datetime.day-date')->field('joined');
        //$this->column('joined_diff', 'Ago', 'datetime.diff')->field('joined');

        if (method_exists($this, 'actionsColumn')) {
            $this->actionsColumn();
            $this->actionsComponent('demo::actions');
        }
    }

    protected function dataset(): iterable
    {
        /** @var Collection<int, array<string, mixed>> $rows */
        $rows = DemoData::rows();

        if (method_exists($this, 'getSearch') && ($query = $this->getSearch()) !== null) {
            $needle = Str::lower($query);

            $rows = $rows->filter(
                static fn (array $row): bool => Str::contains(Str::lower($row['name'] . ' ' . $row['email']), $needle),
            );
        }

        if (method_exists($this, 'applyFilters')) {
            $rows = $this->applyFilters($rows);
        }

        if (method_exists($this, 'hasSorts') && $this->hasSorts()) {
            $rows = $this->applySortBy($rows);
        }

        $page = $this->getPage();

        if (property_exists($this, 'paginationEnabled') && !$this->paginationEnabled) {
            return $rows->values();
        }

        return new LengthAwarePaginator(
            $rows->forPage($page, self::PER_PAGE)->values(),
            $rows->count(),
            self::PER_PAGE,
            $page,
        );
    }
}

