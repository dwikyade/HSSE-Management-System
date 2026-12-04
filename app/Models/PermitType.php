<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermitType extends Model
{
    protected $fillable = ['code', 'name', 'category', 'requires_gas_test', 'gas_interval_minutes', 'is_active'];

    protected $casts = [
        'requires_gas_test' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function templates(): HasMany
    {
        return $this->hasMany(PermitFormTemplate::class);
    }
}
