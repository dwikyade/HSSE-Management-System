<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JsaHazard extends Model
{
    protected $fillable = ['jsa_step_id', 'hazard_description', 'risk_level', 'potential_impact'];

    public function step(): BelongsTo { return $this->belongsTo(JsaStep::class, 'jsa_step_id'); }
    public function controls(): HasMany { return $this->hasMany(JsaControl::class); }
}
