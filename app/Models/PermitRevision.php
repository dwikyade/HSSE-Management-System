<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitRevision extends Model
{
    protected $fillable = ['permit_id', 'revision_number', 'requested_by', 'notes', 'resolved_at'];

    protected $casts = ['resolved_at' => 'datetime'];

    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requested_by'); }
}
