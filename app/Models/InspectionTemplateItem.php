<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionTemplateItem extends Model
{
    protected $fillable = ['template_id', 'section', 'item_code', 'item_description', 'allowed_options', 'sort_order'];

    protected $casts = ['allowed_options' => 'array'];
}
