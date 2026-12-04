<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Illuminate\Database\Eloquent\Model;

final class UuidRecord extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'uuid';

    protected $keyType = 'string';

    protected $guarded = [];
}
