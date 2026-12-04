<?php

declare(strict_types=1);

namespace Piranha\Grid\Models\Concerns;

/**
 * @internal
 */
trait SerializesToArray
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        // @mago-expect analysis:less-specific-return-statement
        return get_object_vars($this);
    }
}
