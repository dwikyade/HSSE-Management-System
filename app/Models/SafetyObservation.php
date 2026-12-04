<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SafetyObservation extends Model
{
    protected $fillable = [
        'tracking_code', 'reporter_name', 'reporter_contact', 'category',
        'area_id', 'location_text', 'description', 'observed_at',
        'status', 'reviewed_by', 'reviewed_at', 'review_notes', 'submitter_ip',
    ];

    protected $casts = [
        'observed_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function attachments(): HasMany { return $this->hasMany(ObservationAttachment::class); }
    public function findings(): HasMany { return $this->hasMany(Finding::class); }
}
