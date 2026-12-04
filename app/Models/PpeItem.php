<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpeItem extends Model
{
    protected $fillable = [
        'code', 'name', 'category', 'unit', 'size', 'minimum_stock', 'current_stock', 'has_expiry', 'is_active',
    ];

    protected $casts = ['has_expiry' => 'boolean', 'is_active' => 'boolean'];

    public function stockTransactions(): HasMany { return $this->hasMany(PpeStockTransaction::class)->latest(); }
    public function distributions(): HasMany { return $this->hasMany(PpeDistribution::class)->latest(); }
    public function inspections(): HasMany { return $this->hasMany(PpeInspection::class)->latest(); }
}
