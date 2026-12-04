<?php

namespace App\Services;

use App\Models\DailyWorkPlan;
use App\Models\Permit;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\HsseNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PermitService
{
    public function evaluateGasSafety(float $o2, float $lel, float $co, float $h2s): array
    {
        $o2Min = (float) Setting::getValue('gas_o2_min', 19.5);
        $o2Max = (float) Setting::getValue('gas_o2_max', 23.5);
        $lelMax = (float) Setting::getValue('gas_lel_max', 10.0);
        $coMax = (float) Setting::getValue('gas_co_max', 25.0);
        $h2sMax = (float) Setting::getValue('gas_h2s_max', 10.0);

        $issues = [];
        if ($o2 < $o2Min || $o2 > $o2Max) {
            $issues[] = "O2 ({$o2}%) di luar batas aman ({$o2Min}% - {$o2Max}%)";
        }
        if ($lel > $lelMax) {
            $issues[] = "LEL ({$lel}%) melebihi batas ({$lelMax}%)";
        }
        if ($co > $coMax) {
            $issues[] = "CO ({$co} ppm) melebihi batas ({$coMax} ppm)";
        }
        if ($h2s > $h2sMax) {
            $issues[] = "H2S ({$h2s} ppm) melebihi batas ({$h2sMax} ppm)";
        }

        return [
            'is_safe' => empty($issues),
            'issues' => $issues,
        ];
    }

    public function hasBlockingChecklistNo(Permit $permit): bool
    {
        return $permit->checklistAnswers()
            ->where('answer', 'No')
            ->whereNull('exception_approved_by')
            ->whereHas('item', fn ($q) => $q->where('block_on_no', true))
            ->exists();
    }

    public function generatePdf(Permit $permit): string
    {
        $permit->load([
            'permitType', 'template', 'company', 'area', 'location', 'workType',
            'jsa', 'hira', 'applicant', 'jobOwner', 'workers', 'equipment',
            'checklistAnswers.item', 'approvals.approver', 'signatures', 'gasReadings',
        ]);

        $pdf = Pdf::loadView('permits.pdf', compact('permit'))->setPaper('a4', 'portrait');
        $path = "permits/pdf/{$permit->permit_number}.pdf";
        Storage::disk('public')->put($path, $pdf->output());
        $permit->update(['pdf_path' => $path]);

        return $path;
    }

    public function syncToDailyWorkPlan(Permit $permit): void
    {
        $plan = DailyWorkPlan::firstOrCreate(
            ['plan_date' => $permit->start_date, 'area_id' => $permit->area_id],
            [
                'plan_number' => 'DWP-' . $permit->start_date->format('Ymd') . '-A' . $permit->area_id,
                'created_by' => $permit->applicant_id,
                'status' => 'Direncanakan',
            ]
        );

        $plan->items()->updateOrCreate(
            ['permit_id' => $permit->id],
            [
                'work_type_id' => $permit->work_type_id,
                'company_id' => $permit->company_id,
                'job_title' => $permit->work_title,
                'description' => $permit->work_description,
                'pic_name' => $permit->vendor_pic_name ?: $permit->applicant->name,
                'planned_workers_count' => $permit->workers()->count(),
                'start_time' => $permit->start_time,
                'end_time' => $permit->end_time,
                'status' => $permit->status === 'Aktif' ? 'Berlangsung' : 'Direncanakan',
            ]
        );
    }

    public function suspendPermit(Permit $permit, User $actor, string $reason): void
    {
        DB::transaction(function () use ($permit, $actor, $reason) {
            $permit->update(['status' => 'Suspend']);
            $permit->approvals()->create([
                'stage' => 'monitoring',
                'approver_id' => $actor->id,
                'role_name' => $actor->getRoleNames()->first() ?? 'System',
                'decision' => 'suspended',
                'comments' => $reason,
                'decided_at' => now(),
            ]);
            $permit->monitoringLogs()->create([
                'log_type' => 'suspend',
                'logged_at' => now(),
                'logged_by' => $actor->id,
                'notes' => $reason,
            ]);
        });

        AuditLogService::log('permit', 'suspend', "Permit {$permit->permit_number} di-SUSPEND: {$reason}", $permit);

        foreach (User::role('HSSE')->get() as $hsse) {
            $hsse->notify(new HsseNotification(
                'PERMIT DISUSPEND (BAHAYA)',
                "Permit {$permit->permit_number} dihentikan karena: {$reason}",
                'permit',
                route('permits.show', $permit),
                'danger'
            ));
        }
    }
}
