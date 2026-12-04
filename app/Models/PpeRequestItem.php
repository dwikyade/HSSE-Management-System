<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpeRequestItem extends Model
{
    protected $fillable = [
        'ppe_request_id', 'ppe_item_id', 'requested_qty', 'approved_qty',
        'distributed_qty', 'procurement_qty', 'recipient_name',
    ];

    public function item(): BelongsTo { return $this->belongsTo(PpeItem::class, 'ppe_item_id'); }
}
