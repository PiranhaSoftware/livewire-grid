<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire\Concerns\Foundation;

use function array_map;
use function class_basename;
use function class_uses_recursive;
use function in_array;
use function method_exists;

/**
 * Required concern. Adds configurable concerns to the component. Concerns
 * can opt in by declaring an init method.
 *
 * @internal
 */
trait Configurable
{
    /**
     * @internal
     *
     * @var list<string>|null
     */
    private ?array $_concerns = null;

    /**
     * @internal
     *
     * @var array<string, string>
     */
    private array $_provides = [];

    /**
     * @internal
     *
     * @var list<string>
     */
    private array $_validation = [];

    /**
     * We need to reconfigure the grid on each request to allow for the use of
     * private member properties. Whilst not as performant, this creates a more
     * secure environment within which the grid can operate and ensures that
     * public properties are not polluted with data that belongs to the grid.
     */
    final public function bootConfigurable(): void
    {
        $this->configure();
    }

    abstract protected function configure(): void;

    /**
     * @return array<string, mixed>
     */
    final protected function getValidationRules(): array
    {
        $rules = [];

        foreach ($this->_validation as $method) {
            /**
             * @var array<string, mixed> $methodRules
             *
             * @mago-expect analysis:string-member-selector
             */
            $methodRules = $this->$method();

            $rules = [...$rules, ...$methodRules];
        }

        return $rules;
    }

    final protected function initConcernConfig(): void
    {
        if ($this->_concerns !== null) {
            return;
        }

        $this->_concerns = [];

        foreach (class_uses_recursive($this) as $trait) {
            $name = class_basename($trait);
            $method = "init{$name}";

            if (method_exists($this, $method)) {
                /**
                 * @var array{
                 *   name?: string,
                 *   provides?: array<string, string>,
                 *   validation?: list<string>,
                 * } $concern
                 *
                 * @mago-expect analysis:string-member-selector
                 */
                $concern = $this->$method();

                $this->_concerns[] = $concern['name'] ?? $name;

                $this->_provides = [...$this->_provides, ...($concern['provides'] ?? [])];
                $this->_validation = [...$this->_validation, ...($concern['validation'] ?? [])];
            }
        }
    }

    /**
     * @param iterable<array-key, mixed> $dataset
     *
     * @return array<string, mixed>
     */
    final protected function providedByConcerns(iterable $dataset): array
    {
        return [
            // @mago-expect analysis:string-member-selector
            ...array_map(fn (string $method) => $this->$method($dataset), $this->_provides),
            'hasConcern' => fn (string $name) => in_array($name, $this->_concerns ?? [], strict: true),
        ];
    }
}
