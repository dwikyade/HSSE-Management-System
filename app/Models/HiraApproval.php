<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HiraApproval extends Model
{
    protected $fillable = ['hira_id', 'user_id', 'role_name', 'decision', 'comments', 'decided_at'];

    protected $casts = ['decided_at' => 'datetime'];

    public function hira(): BelongsTo { return $this->belongsTo(Hira::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
