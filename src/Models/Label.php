<?php

declare(strict_types=1);

namespace Piranha\Grid\Models;

use InvalidArgumentException;
use Piranha\Grid\Models\Concerns\HasStyles;
use Piranha\Grid\Models\Concerns\Renderable;
use Piranha\Grid\Models\Concerns\SerializesToArray;

use function array_key_exists;

final class Label
{
    use HasStyles;
    use Renderable;
    use SerializesToArray;

    /**
     * @var array<string, string>
     */
    private static array $availableTypes = [
        'text' => 'piranha-grid.theme::labels.text',
    ];

    public function __construct(
        public readonly string $text,
        public readonly string $type = 'text',
    ) {
        if (!array_key_exists($type, self::$availableTypes)) {
            throw new InvalidArgumentException("Label type '{$type}' is not recognized.");
        }
    }
}
