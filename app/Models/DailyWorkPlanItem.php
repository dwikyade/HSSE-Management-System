<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyWorkPlanItem extends Model
{
    protected $fillable = [
        'daily_work_plan_id', 'permit_id', 'work_type_id', 'company_id',
        'job_title', 'description', 'pic_name', 'planned_workers_count',
        'start_time', 'end_time', 'status',
    ];

    public function plan(): BelongsTo { return $this->belongsTo(DailyWorkPlan::class, 'daily_work_plan_id'); }
    public function permit(): BelongsTo { return $this->belongsTo(Permit::class); }
    public function workType(): BelongsTo { return $this->belongsTo(WorkType::class); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
}
