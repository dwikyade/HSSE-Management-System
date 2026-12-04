<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SafetyActivity extends Model
{
    protected $fillable = [
        'activity_number', 'title', 'activity_type', 'area_id', 'location_detail',
        'scheduled_start', 'scheduled_end', 'material_summary', 'pic_user_id', 'status',
    ];

    protected $casts = [
        'scheduled_start' => 'datetime',
        'scheduled_end' => 'datetime',
    ];

    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function pic(): BelongsTo { return $this->belongsTo(User::class, 'pic_user_id'); }
    public function participants(): HasMany { return $this->hasMany(ActivityParticipant::class); }
    public function attendances(): HasMany { return $this->hasMany(ActivityAttendance::class); }
    public function documents(): HasMany { return $this->hasMany(ActivityDocument::class); }
    public function evaluations(): HasMany { return $this->hasMany(ActivityEvaluation::class); }
}
