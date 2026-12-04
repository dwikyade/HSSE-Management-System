<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityEvaluation extends Model
{
    protected $fillable = ['safety_activity_id', 'evaluator_id', 'rating', 'summary', 'recommendations'];

    public function evaluator(): BelongsTo { return $this->belongsTo(User::class, 'evaluator_id'); }
}
