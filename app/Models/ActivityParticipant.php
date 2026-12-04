<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ActivityParticipant extends Model
{
    protected $fillable = ['safety_activity_id', 'worker_id', 'participant_name', 'company_name', 'role_or_department'];

    public function attendance(): HasOne { return $this->hasOne(ActivityAttendance::class); }
}
