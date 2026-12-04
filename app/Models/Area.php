<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    protected $fillable = ['code', 'name', 'description', 'spv_user_id', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'spv_user_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }
}
