<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Company;
use App\Models\CorrectiveAction;
use App\Models\DailyWorkPlan;
use App\Models\Equipment;
use App\Models\Finding;
use App\Models\Hira;
use App\Models\Inspection;
use App\Models\InspectionAsset;
use App\Models\InspectionTemplate;
use App\Models\InspectionType;
use App\Models\Jsa;
use App\Models\Location;
use App\Models\Permit;
use App\Models\PermitFormTemplate;
use App\Models\PermitType;
use App\Models\PpeDistribution;
use App\Models\PpeItem;
use App\Models\PpeRequest;
use App\Models\RiskMatrix;
use App\Models\SafetyActivity;
use App\Models\SafetyObservation;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkType;
use Illuminate\Database\Seeder;

class SampleFlowSeeder extends Seeder
{
    public function run(): void
    {
        if (Permit::count() > 0) {
            return;
        }

        $admin = User::where('email', 'admin@hsse.test')->first();
        $hsse = User::where('email', 'hsse@hsse.test')->first();
        $spv = User::where('email', 'spv@hsse.test')->first();
        $vendor = User::where('email', 'vendor@hsse.test')->first();
        $inspector = User::where('email', 'inspector@hsse.test')->first();
        $picCa = User::where('email', 'pic@hsse.test')->first();
        $gudang = User::where('email', 'gudang@hsse.test')->first();

        $vendorComp = Company::where('code', 'SUB-01')->first();
        $areaProd = Area::where('code', 'AREA-PROD')->first();
        $areaWh = Area::where('code', 'AREA-WH')->first();
        $locT1 = Location::where('code', 'LOC-T1')->first();
        $wtHot = WorkType::where('code', 'WT-HOT')->first();
        $wtCs = WorkType::where('code', 'WT-CS')->first();
        $matrix = RiskMatrix::where('is_active', true)->first();
        $workers = Worker::all();
        $eqGas = Equipment::where('code', 'EQ-GD-01')->first();

        // 1. HIRA (1 Disetujui, 1 Diajukan)
        $hiraApproved = Hira::create([
            'document_number' => 'HIRA-20261204-0001',
            'title' => 'HIRA Pengelasan & Pembersihan Tangki T-01',
            'work_type_id' => $wtHot?->id,
            'area_id' => $areaProd?->id,
            'company_id' => $vendorComp?->id,
            'risk_matrix_id' => $matrix?->id,
            'created_by' => $vendor->id,
            'status' => 'Disetujui',
            'version' => 1,
            'approved_by' => $hsse->id,
            'approved_at' => now()->subDay(),
        ]);
        $hItem = $hiraApproved->items()->create([
            'sort_order' => 1,
            'activity' => 'Pengelasan dinding tangki',
            'hazard' => 'Percikan api & uap mudah terbakar',
            'impact' => 'Kebakaran / ledakan',
            'initial_likelihood' => 4,
            'initial_severity' => 4,
            'initial_risk_score' => 16,
            'initial_risk_level' => 'Extreme',
            'residual_likelihood' => 1,
            'residual_severity' => 2,
            'residual_risk_score' => 2,
            'residual_risk_level' => 'Low',
        ]);
        $hItem->controls()->create([
            'control_type' => 'administrasi',
            'description' => 'Gas test awal & berkala tiap 2 jam, siapkan APAR & Fire Watch',
            'pic' => 'PIC Vendor & HSSE',
        ]);
        $hiraApproved->approvals()->create([
            'user_id' => $hsse->id,
            'role_name' => 'HSSE',
            'decision' => 'approved',
            'comments' => 'Pengendalian risiko memadai.',
            'decided_at' => now()->subDay(),
        ]);

        Hira::create([
            'document_number' => 'HIRA-20261204-0002',
            'title' => 'HIRA Pengecatan Struktur Gudang',
            'work_type_id' => $wtHot?->id,
            'area_id' => $areaWh?->id,
            'company_id' => $vendorComp?->id,
            'risk_matrix_id' => $matrix?->id,
            'created_by' => $vendor->id,
            'status' => 'Diajukan',
            'version' => 1,
        ])->items()->create([
            'sort_order' => 1,
            'activity' => 'Aplikasi cat epoxy',
            'hazard' => 'Paparan uap solvent',
            'impact' => 'Gangguan pernapasan',
            'initial_likelihood' => 3,
            'initial_severity' => 3,
            'initial_risk_score' => 9,
            'initial_risk_level' => 'Medium',
            'residual_likelihood' => 1,
            'residual_severity' => 2,
            'residual_risk_score' => 2,
            'residual_risk_level' => 'Low',
        ]);

        // 2. JSA (1 Disetujui, 1 Perlu Revisi)
        $jsaApproved = Jsa::create([
            'document_number' => 'JSA-20261204-0001',
            'title' => 'JSA Masuk Ruang Terbatas & Pengelasan Tangki T-01',
            'work_type_id' => $wtCs?->id,
            'area_id' => $areaProd?->id,
            'company_id' => $vendorComp?->id,
            'hira_id' => $hiraApproved->id,
            'created_by' => $vendor->id,
            'status' => 'Disetujui',
            'version' => 1,
            'approved_by' => $hsse->id,
            'approved_at' => now()->subDay(),
        ]);
        $step1 = $jsaApproved->steps()->create(['step_number' => 1, 'step_description' => 'Isolasi LOTO & purging tangki']);
        $hz1 = $step1->hazards()->create(['hazard_description' => 'Gas beracun / kekurangan O2', 'risk_level' => 'High', 'potential_impact' => 'Asfiksia']);
        $hz1->controls()->create(['control_measure' => 'Blower ventilasi + Gas Test O2/LEL/CO/H2S', 'responsible_person' => 'Gas Tester']);

        $jsaRevision = Jsa::create([
            'document_number' => 'JSA-20261204-0002',
            'title' => 'JSA Pemeliharaan Atap Gudang',
            'area_id' => $areaWh?->id,
            'company_id' => $vendorComp?->id,
            'created_by' => $vendor->id,
            'status' => 'Perlu Revisi',
            'version' => 1,
            'revision_notes' => 'Tambahkan titik tambat (anchor point) full body harness.',
        ]);
        $jsaRevision->steps()->create(['step_number' => 1, 'step_description' => 'Naik ke atap menggunakan scaffolding']);

        // 3. Permits (Aktif Confined Space + Gas Reading, Menunggu SPV Hot Work, Diajukan General)
        $ptGeneral = PermitType::where('code', 'general')->first();
        $tplGeneral = PermitFormTemplate::where('permit_type_id', $ptGeneral->id)->first();
        $ptCs = PermitType::where('code', 'confined_space')->first();
        $tplCs = PermitFormTemplate::where('permit_type_id', $ptCs->id)->first();
        $ptHot = PermitType::where('code', 'hot_work')->first();
        $tplHot = PermitFormTemplate::where('permit_type_id', $ptHot->id)->first();

        // Permit 1: Aktif (Confined Space)
        $permitActive = Permit::create([
            'permit_number' => 'PTW-CON-20261204-0001',
            'permit_type_id' => $ptCs->id,
            'template_id' => $tplCs?->id,
            'project_reference' => 'PRJ-TANK-2026',
            'company_id' => $vendorComp->id,
            'area_id' => $areaProd->id,
            'location_id' => $locT1?->id,
            'exact_location' => 'Tangki T-01 Sisi Utara',
            'work_type_id' => $wtCs?->id,
            'jsa_id' => $jsaApproved->id,
            'hira_id' => $hiraApproved->id,
            'applicant_id' => $vendor->id,
            'vendor_pic_name' => 'Ahmad Fauzi',
            'vendor_supervisor_name' => 'Slamet Riyadi',
            'user_department' => 'Produksi',
            'job_owner_id' => $spv->id,
            'work_title' => 'Pembersihan & Inspeksi Internal Tangki T-01',
            'work_description' => 'Pembersihan sludge dan pemeriksaan visual dinding dalam tangki T-01.',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'ppe_facilities' => ['Helm Safety', 'Safety Shoes', 'Full Body Harness', 'Masker/Respirator', 'APAR'],
            'pic_declaration_accepted' => true,
            'pic_declaration_name' => 'Ahmad Fauzi',
            'pic_declaration_at' => now()->subHours(5),
            'status' => 'Aktif',
            'issued_at' => now()->subHours(2),
        ]);
        $permitActive->workers()->attach($workers->pluck('id')->toArray(), ['role_in_work' => 'Pekerja Ruang Terbatas']);
        if ($eqGas) {
            $permitActive->equipment()->attach($eqGas->id);
        }
        $permitActive->gasReadings()->create([
            'reading_phase' => 'initial',
            'measured_at' => now()->subHours(2),
            'o2_percent' => 20.9,
            'lel_percent' => 0.0,
            'co_ppm' => 0.0,
            'h2s_ppm' => 0.0,
            'instrument_model' => 'BW MicroClip XL',
            'instrument_serial' => 'HW-44120',
            'tester_name' => 'Budi Santoso',
            'tester_user_id' => $hsse->id,
            'is_safe' => true,
            'action_taken' => 'Aman untuk masuk',
        ]);
        $permitActive->approvals()->create([
            'stage' => 'hsse_review',
            'approver_id' => $hsse->id,
            'role_name' => 'HSSE',
            'decision' => 'approved',
            'comments' => 'Gas test awal aman, JSA/HIRA lengkap.',
            'decided_at' => now()->subHours(3),
        ]);
        $permitActive->approvals()->create([
            'stage' => 'spv_area',
            'approver_id' => $spv->id,
            'role_name' => 'SPV Area Kerja',
            'decision' => 'approved',
            'comments' => 'Area siap dan LOTO terpasang.',
            'decided_at' => now()->subHours(2),
        ]);

        // Permit 2: Menunggu SPV (Hot Work)
        $permitWaitSpv = Permit::create([
            'permit_number' => 'PTW-HOT-20261204-0002',
            'permit_type_id' => $ptHot->id,
            'template_id' => $tplHot?->id,
            'company_id' => $vendorComp->id,
            'area_id' => $areaProd->id,
            'exact_location' => 'Jalur Pipa Manifold A',
            'work_type_id' => $wtHot?->id,
            'jsa_id' => $jsaApproved->id,
            'hira_id' => $hiraApproved->id,
            'applicant_id' => $vendor->id,
            'vendor_pic_name' => 'Ahmad Fauzi',
            'job_owner_id' => $spv->id,
            'work_title' => 'Pengelasan Bracket Pipa Manifold',
            'work_description' => 'Pengelasan penyangga pipa jalur utama.',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '16:00',
            'ppe_facilities' => ['Helm Safety', 'Safety Shoes', 'Face Shield', 'Sarung Tangan', 'APAR'],
            'pic_declaration_accepted' => true,
            'pic_declaration_name' => 'Ahmad Fauzi',
            'pic_declaration_at' => now()->subHours(4),
            'status' => 'Menunggu SPV',
        ]);
        $permitWaitSpv->approvals()->create([
            'stage' => 'hsse_review',
            'approver_id' => $hsse->id,
            'role_name' => 'HSSE',
            'decision' => 'approved',
            'comments' => 'Disetujui HSSE, lanjut persetujuan SPV Area.',
            'decided_at' => now()->subHour(),
        ]);

        // Permit 3: Diajukan (General) - siap direview HSSE
        Permit::create([
            'permit_number' => 'PTW-GEN-20261204-0003',
            'permit_type_id' => $ptGeneral->id,
            'template_id' => $tplGeneral?->id,
            'company_id' => $vendorComp->id,
            'area_id' => $areaWh->id,
            'exact_location' => 'Gudang Material Utama',
            'jsa_id' => $jsaApproved->id,
            'hira_id' => $hiraApproved->id,
            'applicant_id' => $vendor->id,
            'vendor_pic_name' => 'Ahmad Fauzi',
            'job_owner_id' => $spv->id,
            'work_title' => 'Perbaikan Rak Penyimpanan Gudang',
            'work_description' => 'Penggantian baut dan penguatan struktur rak.',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'ppe_facilities' => ['Helm Safety', 'Safety Shoes', 'Sarung Tangan'],
            'pic_declaration_accepted' => true,
            'pic_declaration_name' => 'Ahmad Fauzi',
            'pic_declaration_at' => now(),
            'status' => 'Diajukan',
        ]);

        // 4. Daily Work Plan (hari ini, tersinkron dengan Permit Aktif)
        $dwp = DailyWorkPlan::create([
            'plan_number' => 'DWP-' . now()->format('Ymd') . '-A' . $areaProd->id,
            'plan_date' => now()->toDateString(),
            'area_id' => $areaProd->id,
            'created_by' => $spv->id,
            'status' => 'Berlangsung',
        ]);
        $dwp->items()->create([
            'permit_id' => $permitActive->id,
            'work_type_id' => $wtCs?->id,
            'company_id' => $vendorComp->id,
            'job_title' => $permitActive->work_title,
            'description' => $permitActive->work_description,
            'pic_name' => 'Ahmad Fauzi',
            'planned_workers_count' => $workers->count(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'status' => 'Berlangsung',
        ]);

        // 5. Safety Observation (1 Baru, 1 Ditindaklanjuti)
        $obs1 = SafetyObservation::create([
            'tracking_code' => 'OBS-DEMO01',
            'reporter_name' => 'Karyawan Gudang',
            'category' => 'Kondisi Tidak Aman',
            'area_id' => $areaWh->id,
            'location_text' => 'Pintu Timur Gudang Material',
            'description' => 'Kabel roll terkelupas tergenang air di jalur pejalan kaki.',
            'observed_at' => now()->subHours(3),
            'status' => 'Baru',
        ]);

        $obs2 = SafetyObservation::create([
            'tracking_code' => 'OBS-DEMO02',
            'reporter_name' => 'Anonim',
            'category' => 'Near Miss',
            'area_id' => $areaProd->id,
            'location_text' => 'Area Loading Dock',
            'description' => 'Palet barang hampir jatuh karena penumpukan terlalu tinggi.',
            'observed_at' => now()->subDay(),
            'status' => 'Ditindaklanjuti',
            'reviewed_by' => $hsse->id,
            'reviewed_at' => now()->subHours(12),
            'review_notes' => 'Dibuatkan temuan & corrective action untuk penataan ulang.',
        ]);

        // 6. Inspeksi Forklift + Temuan & Corrective Action
        $flType = InspectionType::where('code', 'forklift')->first();
        $flTpl = InspectionTemplate::where('inspection_type_id', $flType->id)->first();
        $flAsset = InspectionAsset::where('inspection_type_id', $flType->id)->first();

        $insp = Inspection::create([
            'inspection_number' => 'INSP-20261204-0001',
            'inspection_type_id' => $flType->id,
            'template_id' => $flTpl->id,
            'inspection_asset_id' => $flAsset?->id,
            'area_id' => $areaWh->id,
            'inspection_date' => now()->toDateString(),
            'inspector_id' => $inspector->id,
            'operator_name' => 'Agus Salim',
            'sio_number' => 'SIO-FL-2026-001',
            'sio_expiry_date' => '2027-01-15',
            'hm_km' => '1420 HM',
            'overall_result' => 'Layak dengan Catatan',
            'has_findings' => true,
            'notes' => 'Back-up alarm terdengar pelan, perlu perbaikan.',
            'status' => 'Selesai',
        ]);
        foreach ($flTpl->items as $idx => $tplItem) {
            $insp->results()->create([
                'template_item_id' => $tplItem->id,
                'result' => $idx === 3 ? 'Tidak Sesuai' : 'Sesuai',
                'notes' => $idx === 3 ? 'Suara back-up alarm lemah' : null,
            ]);
        }

        $finding1 = Finding::create([
            'finding_number' => 'FND-20261204-0001',
            'source_type' => 'inspection',
            'inspection_id' => $insp->id,
            'area_id' => $areaWh->id,
            'title' => 'Back-up Alarm Forklift Lemah',
            'description' => 'Back-up alarm pada Forklift Unit #01 tidak terdengar jelas saat mundur.',
            'priority' => 'High',
            'status' => 'Submitted for Verification',
            'reported_by' => $inspector->id,
        ]);
        $ca1 = CorrectiveAction::create([
            'finding_id' => $finding1->id,
            'action_number' => 'CA-20261204-0001',
            'action_description' => 'Ganti unit buzzer back-up alarm forklift.',
            'pic_user_id' => $picCa->id,
            'due_date' => now()->addDays(2)->toDateString(),
            'status' => 'Submitted for Verification',
            'completion_notes' => 'Buzzer baru sudah terpasang dan diuji.',
            'submitted_at' => now()->subHour(),
        ]);
        $ca1->updates()->create([
            'user_id' => $picCa->id,
            'status_from' => 'Assigned',
            'status_to' => 'Submitted for Verification',
            'notes' => 'Buzzer baru sudah terpasang dan diuji.',
        ]);

        // 7. Safety Activity
        $act = SafetyActivity::create([
            'activity_number' => 'ACT-20261204-0001',
            'title' => 'Toolbox Meeting Pagi: Keselamatan Kerja Ruang Terbatas',
            'activity_type' => 'toolbox_meeting',
            'area_id' => $areaProd->id,
            'location_detail' => 'Pos K3 Area Produksi',
            'scheduled_start' => now()->setTime(7, 30),
            'scheduled_end' => now()->setTime(8, 0),
            'material_summary' => 'Review prosedur LOTO, standby attendant, dan pengukuran gas berkala.',
            'pic_user_id' => $hsse->id,
            'status' => 'Selesai',
        ]);
        foreach ($workers as $w) {
            $part = $act->participants()->create([
                'worker_id' => $w->id,
                'participant_name' => $w->name,
                'company_name' => $vendorComp->name,
            ]);
            $act->attendances()->create([
                'activity_participant_id' => $part->id,
                'attendance_status' => 'Hadir',
                'checked_in_at' => now()->setTime(7, 30),
            ]);
        }
        $act->evaluations()->create([
            'evaluator_id' => $hsse->id,
            'rating' => 5,
            'summary' => 'Seluruh pekerja hadir dan memahami prosedur darurat.',
        ]);

        // 8. PPE Request & Distribution
        $helmet = PpeItem::where('code', 'PPE-HLM-01')->first();
        $harness = PpeItem::where('code', 'PPE-FBH-01')->first();

        $ppeReqPending = PpeRequest::create([
            'request_number' => 'PPER-20261204-0001',
            'requester_id' => $vendor->id,
            'company_id' => $vendorComp->id,
            'area_id' => $areaProd->id,
            'reason' => 'Kebutuhan tambahan pekerja proyek Tangki T-01',
            'status' => 'Diajukan',
        ]);
        $ppeReqPending->items()->create([
            'ppe_item_id' => $harness->id,
            'requested_qty' => 4,
            'recipient_name' => 'Tim Ruang Terbatas',
        ]);

        if ($helmet) {
            $newBal = $helmet->current_stock - 5;
            $helmet->update(['current_stock' => $newBal]);
            $dist = PpeDistribution::create([
                'distribution_number' => 'PPED-20261204-0001',
                'ppe_item_id' => $helmet->id,
                'recipient_name' => 'Slamet Riyadi dkk',
                'quantity' => 5,
                'distributed_date' => now()->toDateString(),
                'notes' => 'Distribusi awal proyek tangki',
                'distributed_by' => $gudang->id,
            ]);
            $helmet->stockTransactions()->create([
                'transaction_type' => 'out',
                'quantity' => 5,
                'balance_after' => $newBal,
                'reference_type' => 'distribution',
                'reference_id' => $dist->id,
                'notes' => 'Distribusi ke Slamet Riyadi dkk',
                'created_by' => $gudang->id,
            ]);
        }
    }
}
