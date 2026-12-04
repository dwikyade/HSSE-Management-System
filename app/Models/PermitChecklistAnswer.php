<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitChecklistAnswer extends Model
{
    protected $fillable = ['permit_id', 'checklist_item_id', 'answer', 'notes', 'exception_approved_by', 'exception_reason'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(PermitChecklistTemplate::class, 'checklist_item_id');
    }
}
