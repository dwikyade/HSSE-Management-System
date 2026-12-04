<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JsaApproval extends Model
{
    protected $fillable = ['jsa_id', 'user_id', 'role_name', 'decision', 'comments', 'decided_at'];

    protected $casts = ['decided_at' => 'datetime'];

    public function jsa(): BelongsTo { return $this->belongsTo(Jsa::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
