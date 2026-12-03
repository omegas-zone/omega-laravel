<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Release extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover',
        'sort',
        'visible',
    ];

    protected $casts = [
        'sort' => 'integer',
        'visible' => 'boolean',
    ];

    public function scopeInDisplayOrder(Builder $query): Builder
    {
        return $query->orderBy('sort')->latest()->orderByDesc('id');
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class);
    }
}
