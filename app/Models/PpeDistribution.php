<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpeDistribution extends Model
{
    protected $fillable = [
        'distribution_number', 'ppe_request_id', 'ppe_item_id', 'worker_id',
        'recipient_name', 'quantity', 'distributed_date', 'receipt_proof_path', 'notes', 'distributed_by',
    ];

    protected $casts = ['distributed_date' => 'date'];

    public function item(): BelongsTo { return $this->belongsTo(PpeItem::class, 'ppe_item_id'); }
    public function worker(): BelongsTo { return $this->belongsTo(Worker::class); }
    public function distributor(): BelongsTo { return $this->belongsTo(User::class, 'distributed_by'); }
}
