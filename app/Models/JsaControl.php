<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JsaControl extends Model
{
    protected $fillable = ['jsa_hazard_id', 'control_measure', 'responsible_person'];

    public function hazard(): BelongsTo { return $this->belongsTo(JsaHazard::class, 'jsa_hazard_id'); }
}
