<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HiraControl extends Model
{
    protected $fillable = ['hira_item_id', 'control_type', 'description', 'pic'];

    public function item(): BelongsTo { return $this->belongsTo(HiraItem::class, 'hira_item_id'); }
}
