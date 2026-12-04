<?php

declare(strict_types=1);

namespace Piranha\Grid\Models\Concerns;

use InvalidArgumentException;

use function array_key_exists;

/**
 * @internal
 *
 * @mago-ignore analysis:all mago really hates that $availableTypes does not exist in this trait
 */
trait Renderable
{
    public ?string $view = null;

    /**
     * @var array<string, mixed>
     */
    public array $viewData = [];

    public static function addType(string $name, string $path): void
    {
        self::$availableTypes[$name] = $path;
    }

    public function getViewPath(): string
    {
        if ($this->view !== null) {
            return $this->view;
        }

        if (array_key_exists($this->type, self::$availableTypes)) {
            return self::$availableTypes[$this->type];
        }

        throw new InvalidArgumentException("Type '{$this->type}' is not recognized.");
    }

    /**
     * @param array<string, mixed> $data
     */
    public function view(string $view, array $data = []): self
    {
        $this->view = $view;
        $this->viewData += $data;

        return $this;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function viewData(array $data = []): self
    {
        $this->viewData = $data;

        return $this;
    }
}
