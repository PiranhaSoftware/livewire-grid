<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Concerns;

use Piranha\Grid\Filters\Exceptions\ParametersNotAcceptedException;

use function array_diff;
use function array_keys;

/**
 * @api
 */
trait AcceptsParameters
{
    /**
     * @var array<string, mixed>
     */
    private array $params = [];

    abstract public function filterName(): string;

    /**
     * @param array<string, mixed> $params
     */
    public function withParams(array $params): static
    {
        $unknown = array_diff(array_keys($params), $this->paramNames());

        if ($unknown !== []) {
            throw new ParametersNotAcceptedException($params, $this->filterName(), $this->paramNames());
        }

        $this->checkParams($params);

        $configured = clone $this;
        $configured->params = $params;

        return $configured;
    }

    /**
     * @param array<string, mixed> $params
     */
    abstract protected function checkParams(array $params): void;

    /**
     * @return list<string>
     */
    abstract protected function paramNames(): array;

    protected function param(string $name): mixed
    {
        return $this->params[$name] ?? null;
    }
}
