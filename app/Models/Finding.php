<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Finding extends Model
{
    protected $fillable = [
        'finding_number', 'source_type', 'inspection_id', 'safety_observation_id',
        'area_id', 'title', 'description', 'priority', 'status', 'reported_by',
    ];

    public function inspection(): BelongsTo { return $this->belongsTo(Inspection::class); }
    public function safetyObservation(): BelongsTo { return $this->belongsTo(SafetyObservation::class); }
    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function reporter(): BelongsTo { return $this->belongsTo(User::class, 'reported_by'); }
    public function correctiveActions(): HasMany { return $this->hasMany(CorrectiveAction::class); }
}
