<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitChecklistTemplate extends Model
{
    protected $fillable = ['template_id', 'category', 'item_code', 'question_text', 'allow_na', 'block_on_no', 'sort_order'];

    protected $casts = [
        'allow_na' => 'boolean',
        'block_on_no' => 'boolean',
    ];
}
