<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionAsset extends Model
{
    protected $fillable = [
        'inspection_type_id', 'equipment_id', 'area_id', 'asset_code',
        'name', 'brand_model', 'serial_number', 'capacity', 'location_detail', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function inspectionType(): BelongsTo { return $this->belongsTo(InspectionType::class); }
    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function inspections(): HasMany { return $this->hasMany(Inspection::class)->latest('inspection_date'); }
}
