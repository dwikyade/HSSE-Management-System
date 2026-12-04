<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HiraItem extends Model
{
    protected $fillable = [
        'hira_id', 'sort_order', 'activity', 'hazard', 'impact',
        'initial_likelihood', 'initial_severity', 'initial_risk_score', 'initial_risk_level',
        'residual_likelihood', 'residual_severity', 'residual_risk_score', 'residual_risk_level',
    ];

    public function hira(): BelongsTo { return $this->belongsTo(Hira::class); }
    public function controls(): HasMany { return $this->hasMany(HiraControl::class); }
}
