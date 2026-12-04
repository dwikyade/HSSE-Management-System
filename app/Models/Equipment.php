<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    protected $table = 'equipment';

    protected $fillable = [
        'company_id', 'area_id', 'code', 'name', 'category',
        'brand_model', 'serial_number', 'capacity', 'status',
        'last_inspection_date', 'next_inspection_date',
    ];

    protected $casts = [
        'last_inspection_date' => 'date',
        'next_inspection_date' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function operatorAssignments(): HasMany
    {
        return $this->hasMany(EquipmentOperatorAssignment::class);
    }
}
