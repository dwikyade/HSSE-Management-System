<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityAttendance extends Model
{
    protected $fillable = ['safety_activity_id', 'activity_participant_id', 'attendance_status', 'checked_in_at', 'notes'];

    protected $casts = ['checked_in_at' => 'datetime'];
}
