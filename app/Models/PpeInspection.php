<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpeInspection extends Model
{
    protected $fillable = [
        'ppe_item_id', 'inspection_date', 'condition', 'quantity_checked', 'quantity_damaged', 'notes', 'inspector_id',
    ];

    protected $casts = ['inspection_date' => 'date'];

    public function item(): BelongsTo { return $this->belongsTo(PpeItem::class, 'ppe_item_id'); }
    public function inspector(): BelongsTo { return $this->belongsTo(User::class, 'inspector_id'); }
}
