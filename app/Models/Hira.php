<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hira extends Model
{
    protected $fillable = [
        'document_number', 'title', 'work_type_id', 'area_id', 'company_id',
        'risk_matrix_id', 'created_by', 'status', 'version', 'parent_hira_id',
        'approved_by', 'approved_at', 'revision_notes',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function workType(): BelongsTo { return $this->belongsTo(WorkType::class); }
    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function riskMatrix(): BelongsTo { return $this->belongsTo(RiskMatrix::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }
    public function items(): HasMany { return $this->hasMany(HiraItem::class)->orderBy('sort_order'); }
    public function approvals(): HasMany { return $this->hasMany(HiraApproval::class)->latest('decided_at'); }
}
