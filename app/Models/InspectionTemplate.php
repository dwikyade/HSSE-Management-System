<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionTemplate extends Model
{
    protected $fillable = [
        'inspection_type_id', 'document_number', 'revision', 'effective_date',
        'frequency', 'title', 'source_document', 'is_active', 'created_by',
    ];

    protected $casts = ['effective_date' => 'date', 'is_active' => 'boolean'];

    public function inspectionType(): BelongsTo { return $this->belongsTo(InspectionType::class); }
    public function items(): HasMany { return $this->hasMany(InspectionTemplateItem::class, 'template_id')->orderBy('sort_order'); }
}
