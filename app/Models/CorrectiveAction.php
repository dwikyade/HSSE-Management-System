<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CorrectiveAction extends Model
{
    protected $fillable = [
        'finding_id', 'action_number', 'action_description', 'pic_user_id',
        'due_date', 'status', 'completion_notes', 'evidence_path',
        'submitted_at', 'verified_by', 'verified_at', 'verification_notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function finding(): BelongsTo { return $this->belongsTo(Finding::class); }
    public function pic(): BelongsTo { return $this->belongsTo(User::class, 'pic_user_id'); }
    public function verifier(): BelongsTo { return $this->belongsTo(User::class, 'verified_by'); }
    public function updates(): HasMany { return $this->hasMany(CorrectiveActionUpdate::class)->latest(); }
}
