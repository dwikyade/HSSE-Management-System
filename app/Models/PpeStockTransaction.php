<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpeStockTransaction extends Model
{
    protected $fillable = [
        'ppe_item_id', 'transaction_type', 'quantity', 'balance_after',
        'reference_type', 'reference_id', 'batch_number', 'expiry_date', 'notes', 'created_by',
    ];

    protected $casts = ['expiry_date' => 'date'];

    public function item(): BelongsTo { return $this->belongsTo(PpeItem::class, 'ppe_item_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
