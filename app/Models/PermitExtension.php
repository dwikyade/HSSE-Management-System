<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitExtension extends Model
{
    protected $fillable = [
        'permit_id', 'requested_by', 'old_end_date', 'old_end_time',
        'new_end_date', 'new_end_time', 'reason', 'status',
        'approved_by', 'decided_at', 'decision_notes',
    ];

    protected $casts = [
        'old_end_date' => 'date',
        'new_end_date' => 'date',
        'decided_at' => 'datetime',
    ];

    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requested_by'); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }
}
