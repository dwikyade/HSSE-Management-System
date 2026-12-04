<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitFormField extends Model
{
    protected $fillable = ['section_id', 'field_key', 'label', 'field_type', 'options', 'is_required', 'sort_order'];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
    ];
}
