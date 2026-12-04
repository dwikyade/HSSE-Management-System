<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jsa extends Model
{
    protected $fillable = [
        'document_number', 'title', 'work_type_id', 'area_id', 'company_id',
        'hira_id', 'created_by', 'status', 'version', 'parent_jsa_id',
        'approved_by', 'approved_at', 'revision_notes',
    ];

    protected $casts = ['approved_at' => 'datetime'];

    public function workType(): BelongsTo { return $this->belongsTo(WorkType::class); }
    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function hira(): BelongsTo { return $this->belongsTo(Hira::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }
    public function steps(): HasMany { return $this->hasMany(JsaStep::class)->orderBy('step_number'); }
    public function approvals(): HasMany { return $this->hasMany(JsaApproval::class)->latest('decided_at'); }
}
