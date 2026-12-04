<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorrectiveActionUpdate extends Model
{
    protected $fillable = ['corrective_action_id', 'user_id', 'status_from', 'status_to', 'notes', 'attachment_path'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
