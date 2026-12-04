<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpeRequest extends Model
{
    protected $fillable = [
        'request_number', 'requester_id', 'company_id', 'area_id', 'reason',
        'status', 'reviewed_by', 'reviewed_at', 'review_notes',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requester_id'); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function items(): HasMany { return $this->hasMany(PpeRequestItem::class); }
}
