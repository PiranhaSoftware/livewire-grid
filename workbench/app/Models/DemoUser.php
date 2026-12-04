<?php

declare(strict_types=1);

namespace Workbench\App\Models;

use Illuminate\Database\Eloquent\Model;
use Workbench\App\Support\DemoDatabase;

/**
 * @property list<string> $roles
 */
final class DemoUser extends Model
{
    public $timestamps = false;

    protected $connection = DemoDatabase::CONNECTION;

    protected $guarded = [];

    protected $table = DemoDatabase::TABLE;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'roles' => 'array',
            'score' => 'integer',
            'verified' => 'boolean',
        ];
    }
}

