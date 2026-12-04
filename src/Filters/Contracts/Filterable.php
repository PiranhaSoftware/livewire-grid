<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Contracts;

use Piranha\Grid\Filters\Exceptions\OperatorNotSupportedException;

/**
 * @api
 */
interface Filterable
{
    public function emptyValue(): mixed;

    public function filterName(): string;

    /**
     * @throws OperatorNotSupportedException
     */
    public function normalise(string $operator, mixed $value): mixed;

    /**
     * @return array<string, string>
     */
    public function operators(): array;

    /**
     * The '' key applies to the value itself, 'min' applies to value.min, etc.
     *
     * @return array<string, mixed>
     */
    public function rules(): array;

    public function view(): string;
}
