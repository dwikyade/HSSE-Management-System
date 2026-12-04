<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkType extends Model
{
    protected $fillable = [
        'code', 'name', 'requires_jsa', 'requires_hira',
        'requires_confined_space', 'requires_hot_work',
        'requires_working_at_height', 'requires_excavation',
        'requires_painting', 'is_active',
    ];

    protected $casts = [
        'requires_jsa' => 'boolean',
        'requires_hira' => 'boolean',
        'requires_confined_space' => 'boolean',
        'requires_hot_work' => 'boolean',
        'requires_working_at_height' => 'boolean',
        'requires_excavation' => 'boolean',
        'requires_painting' => 'boolean',
        'is_active' => 'boolean',
    ];
}
