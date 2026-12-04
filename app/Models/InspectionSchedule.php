<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionSchedule extends Model
{
    protected $fillable = ['inspection_asset_id', 'template_id', 'next_due_date', 'frequency', 'assigned_inspector_id', 'is_active'];

    protected $casts = ['next_due_date' => 'date', 'is_active' => 'boolean'];

    public function asset(): BelongsTo { return $this->belongsTo(InspectionAsset::class, 'inspection_asset_id'); }
    public function template(): BelongsTo { return $this->belongsTo(InspectionTemplate::class, 'template_id'); }
    public function assignedInspector(): BelongsTo { return $this->belongsTo(User::class, 'assigned_inspector_id'); }
}
