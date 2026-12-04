<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitApproval extends Model
{
    protected $fillable = ['permit_id', 'stage', 'approver_id', 'role_name', 'decision', 'comments', 'decided_at'];

    protected $casts = ['decided_at' => 'datetime'];

    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approver_id'); }
}
