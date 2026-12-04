<?php

namespace App\Console\Commands;

use App\Models\CorrectiveAction;
use App\Models\InspectionSchedule;
use App\Models\Permit;
use App\Models\User;
use App\Models\WorkerCertification;
use App\Notifications\HsseNotification;
use Illuminate\Console\Command;

class CheckHsseReminders extends Command
{
    protected $signature = 'hsse:check-reminders';
    protected $description = 'Cek pengingat pengukuran gas 2 jam, tenggat corrective action, jadwal inspeksi, dan masa berlaku SIO';

    public function handle(): int
    {
        $hsseUsers = User::role('HSSE')->get();

        // 1. Confined space active permits needing 2-hour gas re-measurement
        $confinedPermits = Permit::with('gasReadings', 'permitType')
            ->where('status', 'Aktif')
            ->whereHas('permitType', fn ($q) => $q->where('requires_gas_test', true))
            ->get();

        foreach ($confinedPermits as $permit) {
            $lastReading = $permit->gasReadings->first();
            $interval = $permit->permitType->gas_interval_minutes ?: 120;
            if (! $lastReading || $lastReading->measured_at->diffInMinutes(now()) >= $interval) {
                $permit->monitoringLogs()->create([
                    'log_type' => 'gas_reminder',
                    'logged_at' => now(),
                    'notes' => "Pengingat otomatis pengukuran gas berkala ({$interval} menit).",
                ]);
                foreach ($hsseUsers as $hsse) {
                    $hsse->notify(new HsseNotification(
                        'Pengingat Pengukuran Gas',
                        "Permit Ruang Terbatas {$permit->permit_number} memerlukan pengukuran gas berkala.",
                        'permit',
                        route('permits.show', $permit),
                        'warning'
                    ));
                }
            }
        }

        // 2. Corrective Actions due within 2 days
        $dueCas = CorrectiveAction::with(['pic', 'finding'])
            ->where('status', '!=', 'Closed')
            ->whereDate('due_date', '<=', now()->addDays(2)->toDateString())
            ->get();

        foreach ($dueCas as $ca) {
            $ca->pic?->notify(new HsseNotification(
                'Tenggat Corrective Action',
                "CA {$ca->action_number} jatuh tempo pada {$ca->due_date->format('d/m/Y')}.",
                'finding',
                route('findings.show', $ca->finding),
                'warning'
            ));
        }

        // 3. SIO expiring within 30 days
        $expiringSios = WorkerCertification::with('worker')
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', now()->addDays(30)->toDateString())
            ->get();

        foreach ($expiringSios as $cert) {
            foreach ($hsseUsers as $hsse) {
                $hsse->notify(new HsseNotification(
                    'Masa Berlaku SIO Mendekati Habis',
                    "SIO {$cert->certificate_type} milik {$cert->worker->name} berakhir pada {$cert->expiry_date->format('d/m/Y')}.",
                    'master',
                    route('master.workers'),
                    'warning'
                ));
            }
        }

        // 4. Inspection schedules due today or overdue
        $dueSchedules = InspectionSchedule::with(['asset', 'assignedInspector'])
            ->where('is_active', true)
            ->whereDate('next_due_date', '<=', now()->toDateString())
            ->get();

        foreach ($dueSchedules as $sch) {
            $target = $sch->assignedInspector ?: $hsseUsers->first();
            $target?->notify(new HsseNotification(
                'Jadwal Inspeksi Jatuh Tempo',
                "Aset {$sch->asset->name} dijadwalkan inspeksi pada {$sch->next_due_date->format('d/m/Y')}.",
                'inspection',
                route('inspections.create'),
                'info'
            ));
        }

        $this->info('HSSE reminders checked successfully.');
        return self::SUCCESS;
    }
}
