<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Office extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'code',
        'description',
        'is_active',
        'sort_order',
    ];

    /**
     * Parent office (nullable).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'parent_id');
    }

    /**
     * Direct children.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Office::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Recursive descendants helper for eager loading.
     */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }
}
