<?php

declare(strict_types=1);

namespace Piranha\Grid\Tests\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Record extends Model
{
    protected $guarded = [];

    /**
     * @var list<string>
     */
    protected $hidden = ['secret'];

    /**
     * @return HasMany<RecordRole, $this>
     */
    public function roles(): HasMany
    {
        return $this->hasMany(RecordRole::class);
    }

    /**
     * @param Builder<self> $query
     */
    public function scopeNameIs(Builder $query, string $operator, mixed $value): void
    {
        $query->where('scoped_name', $operator === 'contains' ? 'like' : '=', $value);
    }
}
