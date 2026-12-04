<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inspection extends Model
{
    protected $fillable = [
        'inspection_number', 'inspection_type_id', 'template_id', 'inspection_asset_id',
        'area_id', 'inspection_date', 'period_label', 'inspector_id',
        'operator_worker_id', 'operator_name', 'sio_number', 'sio_expiry_date',
        'hm_km', 'overall_result', 'has_findings', 'notes', 'approved_by', 'approved_at', 'status',
    ];

    protected $casts = [
        'inspection_date' => 'date',
        'sio_expiry_date' => 'date',
        'has_findings' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function inspectionType(): BelongsTo { return $this->belongsTo(InspectionType::class); }
    public function template(): BelongsTo { return $this->belongsTo(InspectionTemplate::class, 'template_id'); }
    public function asset(): BelongsTo { return $this->belongsTo(InspectionAsset::class, 'inspection_asset_id'); }
    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function inspector(): BelongsTo { return $this->belongsTo(User::class, 'inspector_id'); }
    public function operator(): BelongsTo { return $this->belongsTo(Worker::class, 'operator_worker_id'); }
    public function results(): HasMany { return $this->hasMany(InspectionItemResult::class); }
    public function attachments(): HasMany { return $this->hasMany(InspectionAttachment::class); }
    public function findings(): HasMany { return $this->hasMany(Finding::class); }
}
