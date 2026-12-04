<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionType extends Model
{
    protected $fillable = ['code', 'name', 'category', 'requires_sio', 'is_active'];

    protected $casts = ['requires_sio' => 'boolean', 'is_active' => 'boolean'];

    public function templates(): HasMany { return $this->hasMany(InspectionTemplate::class); }
    public function assets(): HasMany { return $this->hasMany(InspectionAsset::class); }
}
