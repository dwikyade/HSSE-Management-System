<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermitFormSection extends Model
{
    protected $fillable = ['template_id', 'code', 'title', 'sort_order'];

    public function fields(): HasMany
    {
        return $this->hasMany(PermitFormField::class, 'section_id')->orderBy('sort_order');
    }
}
