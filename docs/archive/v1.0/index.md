---
layout: home
pageClass: home-page
title: PiranhaGrid
description: The small, but powerful, data grid package for Laravel Livewire

hero:
  name: PiranhaGrid
  text: Aggressively Simple Data Grid for Livewire
  tagline:
    Small, yet powerful, PiranhaGrid provides sorting, filtering, searching,
    pagination, actions, and more. Wrapped in a fully themeable package that
    works with any dataset.
  actions:
    - theme: brand
      text: Get Started
      link: /getting-started/install
    - theme: alt
      text: Configure a Grid
      link: /getting-started/configure

features:
  - title: Decoupled Dataset
    details:
      Eloquent, query builders, collections, any iterable, tucked behind a
      service or repo, PiranhaGrid doesn't care.
    link: /getting-started/dataset
  - title: Extremely Extensible
    details:
      Stackable themes, columns, labels, actions, every view, every class, and
      all the features. PiranhaGrid is built to be extended.
    link: /extending/concerns
  - title: Themeable
    details:
      Themes for Tailwind 4, DaisyUI 5, Flux 2, Flowbite 4, and Bootstrap 6 are
      bundled. Or efforlessly roll your own.
    link: /themes/configure
---

<div class="home-example">
<div class="home-example__text">

## Describe Columns, Pop in a Dataset, and Render

No faff, no boilerplate, just a simple Livewire component that describes your
dataset.

Unlike other grid packages, PiranhaGrid doesn't care what your dataset is, so
you can use Eloquent, query builders, collections, or any iterable.

If you're fond of layers, PiranhaGrid provides structured query data, so you can
hide that nasty business logic away from your presentation layer.

No view needed, just render the component in Blade:

```blade
<livewire:users-grid />
```

</div>
<div class="home-example__code vp-doc">

```php
final class UsersGrid extends Component
{
    use HasFiltering;
    use HasSorting;

    protected function configure(): void
    {
        $this->defaultSort('joined', 'desc');

        $this->column('id', '#')->sortable();

        $this
            ->column('name', __('Name'))
            ->sortable()
            ->filter();

        $this
            ->column('email', __('Email'), type: 'email')
            ->sortable()
            ->filter();

        $this
            ->column('joined', __('Joined'), type: 'datetime')
            ->sortable()
            ->filter(type: 'date');
    }

    protected function dataset(): LengthAwarePaginator
    {
        $query = User::query()
            |> $this->applyQueryFilters(...)
            |> $this->applyOrderBy(...);

        return $query->paginate();
    }
}
```

</div>
</div>

<style>
.home-example {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: 3rem;
  max-width: 1152px;
  margin: 5rem auto 0;
}
.home-example__text h2 {
  margin: 0 0 1rem;
  padding: 0;
  border: 0;
  font-size: 2.5rem;
  font-weight: 600;
  line-height: 1.2;
  letter-spacing: -0.02em;
}
.home-example__text p {
  margin: 0 0 1rem;
  color: var(--vp-c-text-2);
  line-height: 1.7;
}
@media (min-width: 960px) {
  .home-example {
    grid-template-columns: minmax(0, 2fr) minmax(0, 3fr);
    gap: 3rem;
    align-items: top;
  }
}
</style>
