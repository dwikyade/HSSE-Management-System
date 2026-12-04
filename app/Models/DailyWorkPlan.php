<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyWorkPlan extends Model
{
    protected $fillable = ['plan_number', 'plan_date', 'area_id', 'created_by', 'status', 'notes'];

    protected $casts = ['plan_date' => 'date'];

    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function items(): HasMany { return $this->hasMany(DailyWorkPlanItem::class); }
}
