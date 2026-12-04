<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JsaStep extends Model
{
    protected $fillable = ['jsa_id', 'step_number', 'step_description'];

    public function jsa(): BelongsTo { return $this->belongsTo(Jsa::class); }
    public function hazards(): HasMany { return $this->hasMany(JsaHazard::class); }
}
