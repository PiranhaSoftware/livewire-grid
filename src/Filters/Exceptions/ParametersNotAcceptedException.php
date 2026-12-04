<?php

declare(strict_types=1);

namespace Piranha\Grid\Filters\Exceptions;

use LogicException;

use function array_diff;
use function array_keys;
use function count;
use function implode;

final class ParametersNotAcceptedException extends LogicException
{
    /**
     * @param array<string, mixed> $params
     * @param list<string> $available
     */
    public function __construct(array $params, string $filter, array $available = [])
    {
        if ($available === []) {
            parent::__construct(
                "The {$filter} filter does not accept any params.",
            );

            return;
        }

        $unknown = array_diff(array_keys($params), $available);

        parent::__construct(
            "The {$filter} filter does not accept "
            . (count($unknown) === 1 ? 'the param' : 'the params')
            . " '"
            . implode("', '", $unknown)
            . "'. It accepts: "
            . implode(', ', $available)
            . '.',
        );
    }
}
