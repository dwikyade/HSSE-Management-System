<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitMonitoringLog extends Model
{
    protected $fillable = ['permit_id', 'log_type', 'logged_at', 'logged_by', 'notes'];

    protected $casts = ['logged_at' => 'datetime'];

    public function logger(): BelongsTo { return $this->belongsTo(User::class, 'logged_by'); }
}
