<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermitFormTemplate extends Model
{
    protected $fillable = [
        'permit_type_id', 'document_number', 'revision', 'effective_date',
        'language', 'title', 'source_document', 'approval_matrix', 'is_active', 'created_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'approval_matrix' => 'array',
        'is_active' => 'boolean',
    ];

    public function permitType(): BelongsTo { return $this->belongsTo(PermitType::class); }
    public function sections(): HasMany { return $this->hasMany(PermitFormSection::class, 'template_id')->orderBy('sort_order'); }
    public function checklistItems(): HasMany { return $this->hasMany(PermitChecklistTemplate::class, 'template_id')->orderBy('sort_order'); }
}
