<?php

declare(strict_types=1);

namespace Piranha\Grid\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Override;
use Piranha\Grid\Livewire\Concerns\Features\HasColumns;
use Piranha\Grid\Livewire\Concerns\Features\HasLabels;
use Piranha\Grid\Livewire\Concerns\Features\HasPages;
use Piranha\Grid\Livewire\Concerns\Features\HasRows;
use Piranha\Grid\Livewire\Concerns\Foundation\Configurable;
use Piranha\Grid\Livewire\Concerns\Foundation\Themeable;

use function abort;
use function array_filter;
use function implode;
use function view;

use const ARRAY_FILTER_USE_BOTH;

/**
 * @api
 *
 * @method MessageBag getErrorBag()
 */
abstract class Component extends \Livewire\Component
{
    use Configurable;
    use HasLabels;
    use HasColumns;
    use HasPages;
    use HasRows;
    use Themeable;

    /**
     * A unique name is required for each table to ensure they play nicely
     * together when rendered on the same page.
     */
    #[Locked]
    public ?string $tableName = null;

    /**
     * This message is displayed when the dataset is empty.
     *
     * @internal
     */
    private ?string $_noRecordsMessage = null;

    /**
     * This message is displayed when there are no filter or search results to
     * display.
     *
     * @internal
     */
    private ?string $_noResultsMessage = null;

    /**
     * @internal
     *
     * @var array<string, string|bool>
     */
    private array $_elementAttributes = [];

    /**
     * @internal
     *
     * @var iterable<array-key, mixed>|null
     */
    private ?iterable $_dataset = null;

    /**
     * @internal
     *
     * @var array<string, mixed>|null
     */
    private ?array $_viewData = null;

    public function render(): View
    {
        $this->initConcernConfig();
        $this->activateTheme();

        // prior to fetching the dataset, we'll ensure the component is
        // validated, as sorting and filtering may be applied
        $this->validateDatatable();

        return view('piranha-grid::component', [
            ...$this->getViewData(),
        ]);
    }

    /**
     * @return iterable<array-key, mixed>
     */
    abstract protected function dataset(): iterable;

    /**
     * Check for validation errors without throwing or loosing the current
     * error bag.
     */
    final protected function checkDatatable(): MessageBag
    {
        $rules = $this->getValidationRules();

        if (count($rules) === 0) {
            return new MessageBag();
        }

        /** @var array<string, list<string>> $before */
        $before = $this->getErrorBag()->toArray();

        try {
            $this->validate($rules);

            return new MessageBag();
        } catch (ValidationException $e) {
            return $e->validator->errors();
        } finally {
            $this->setErrorBag(new MessageBag($before));
        }
    }

    /**
     * @return iterable<array-key, mixed>
     */
    final protected function getDataset(): iterable
    {
        // this may be called multiple times, so we'll cache the result
        $this->_dataset ??= $this->dataset();

        return $this->_dataset;
    }

    /**
     * If you want to generate a custom table name at runtime, you can override
     * this method.
     */
    protected function getTableName(): string
    {
        // we'll cache the table name in memory to ensure it remains consistent
        $this->tableName ??= (string) Str::uuid();

        return $this->tableName;
    }

    /**
     * @return array<string, mixed>
     */
    #[Override]
    final protected function getViewData(): array
    {
        $dataset = $this->getDataset();

        // this may be called multiple times, so we'll cache the result
        $this->_viewData ??= [
            ...$this->viewData(), // custom view data
            'dataset' => $dataset,
            'tableName' => $this->getTableName(),
            'noRecordsMessage' => $this->_noRecordsMessage ?? __('Nothing to see here.'),
            'noResultsMessage' => $this->_noResultsMessage ?? __('Your query returned no results.'),
            'elementAttributes' => $this->_elementAttributes,
            ...$this->providedByConcerns($dataset),
        ];

        return $this->_viewData;
    }

    /**
     * @mago-expect analysis:unused-parameter $key
     */
    protected function isRecoverableGridError(string $key): bool
    {
        return false;
    }

    final protected function noRecordsMessage(string $message): self
    {
        $this->_noRecordsMessage = $message;

        return $this;
    }

    final protected function noResultsMessage(string $message): self
    {
        $this->_noResultsMessage = $message;

        return $this;
    }

    /**
     * @mago-expect analysis:unused-parameter $errors
     */
    protected function syncGridErrors(MessageBag $errors): void {}

    final protected function validateDatatable(): MessageBag
    {
        $errors = $this->checkDatatable();

        /** @var list<string> $rejected */
        $rejected = Arr::flatten(
            array_filter(
                $errors->messages(),
                // @mago-expect analysis:unused-parameter $messages
                fn (array $messages, string $key): bool => !$this->isRecoverableGridError($key),
                ARRAY_FILTER_USE_BOTH,
            ),
        )
            |> array_values(...);

        if ($rejected !== []) {
            // livewire swallows validation exceptions thrown during rendering,
            // so we'll reject the request instead
            abort(422, 'Invalid grid state: ' . implode(' ', $rejected));
        }

        $this->syncGridErrors($errors);

        return $errors;
    }

    /**
     * This view data is shared with all views controlled by this table
     * component.
     *
     * If you want to customise view data, you can override this method.
     *
     * @return array<string, mixed>
     */
    protected function viewData(): array
    {
        return [];
    }

    final protected function withAttribute(string $name, string|bool $value): self
    {
        $this->_elementAttributes[$name] = $value;

        return $this;
    }
}
