<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitGasReading extends Model
{
    protected $fillable = [
        'permit_id', 'reading_phase', 'measured_at',
        'o2_percent', 'lel_percent', 'co_ppm', 'h2s_ppm',
        'instrument_model', 'instrument_serial', 'instrument_calibrated_date',
        'tester_name', 'tester_user_id', 'is_safe', 'action_taken',
    ];

    protected $casts = [
        'measured_at' => 'datetime',
        'instrument_calibrated_date' => 'date',
        'is_safe' => 'boolean',
    ];
}
