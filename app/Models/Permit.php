<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permit extends Model
{
    protected $fillable = [
        'permit_number', 'permit_type_id', 'template_id', 'parent_permit_id',
        'project_reference', 'company_id', 'area_id', 'location_id', 'exact_location',
        'work_type_id', 'jsa_id', 'hira_id', 'applicant_id',
        'vendor_pic_name', 'vendor_supervisor_name', 'user_department', 'job_owner_id',
        'work_title', 'work_description', 'start_date', 'end_date', 'start_time', 'end_time',
        'work_classifications', 'ppe_facilities',
        'pic_declaration_accepted', 'pic_declaration_name', 'pic_declaration_at',
        'status', 'pdf_path', 'issued_at', 'closed_at', 'closure_notes', 'closed_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'work_classifications' => 'array',
        'ppe_facilities' => 'array',
        'pic_declaration_accepted' => 'boolean',
        'pic_declaration_at' => 'datetime',
        'issued_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function permitType(): BelongsTo { return $this->belongsTo(PermitType::class); }
    public function template(): BelongsTo { return $this->belongsTo(PermitFormTemplate::class, 'template_id'); }
    public function parentPermit(): BelongsTo { return $this->belongsTo(Permit::class, 'parent_permit_id'); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function location(): BelongsTo { return $this->belongsTo(Location::class); }
    public function workType(): BelongsTo { return $this->belongsTo(WorkType::class); }
    public function jsa(): BelongsTo { return $this->belongsTo(Jsa::class); }
    public function hira(): BelongsTo { return $this->belongsTo(Hira::class); }
    public function applicant(): BelongsTo { return $this->belongsTo(User::class, 'applicant_id'); }
    public function jobOwner(): BelongsTo { return $this->belongsTo(User::class, 'job_owner_id'); }
    public function closedByUser(): BelongsTo { return $this->belongsTo(User::class, 'closed_by'); }

    public function relatedSpecialPermits(): BelongsToMany
    {
        return $this->belongsToMany(Permit::class, 'permit_related_permits', 'general_permit_id', 'special_permit_id');
    }

    public function workers(): BelongsToMany
    {
        return $this->belongsToMany(Worker::class, 'permit_workers')->withPivot('role_in_work')->withTimestamps();
    }

    public function equipment(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'permit_equipment')->withPivot('notes')->withTimestamps();
    }

    public function formSubmissions(): HasMany { return $this->hasMany(PermitFormSubmission::class); }
    public function checklistAnswers(): HasMany { return $this->hasMany(PermitChecklistAnswer::class); }
    public function attachments(): HasMany { return $this->hasMany(PermitAttachment::class); }
    public function approvals(): HasMany { return $this->hasMany(PermitApproval::class)->latest('decided_at'); }
    public function signatures(): HasMany { return $this->hasMany(PermitSignature::class)->latest('signed_at'); }
    public function revisions(): HasMany { return $this->hasMany(PermitRevision::class)->latest(); }
    public function extensions(): HasMany { return $this->hasMany(PermitExtension::class)->latest(); }
    public function gasReadings(): HasMany { return $this->hasMany(PermitGasReading::class)->latest('measured_at'); }
    public function monitoringLogs(): HasMany { return $this->hasMany(PermitMonitoringLog::class)->latest('logged_at'); }

    public function canGeneratePdf(): bool
    {
        return in_array($this->status, ['Disetujui HSSE', 'Menunggu SPV', 'Aktif', 'Menunggu Penutupan', 'Ditutup']);
    }
}
