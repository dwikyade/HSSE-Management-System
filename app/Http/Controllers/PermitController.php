<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Company;
use App\Models\Equipment;
use App\Models\Hira;
use App\Models\Jsa;
use App\Models\Location;
use App\Models\Permit;
use App\Models\PermitExtension;
use App\Models\PermitFormTemplate;
use App\Models\PermitType;
use App\Models\Setting;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkType;
use App\Notifications\HsseNotification;
use App\Services\AuditLogService;
use App\Services\PermitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PermitController extends Controller
{
    public function __construct(private PermitService $permitService) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $isSubcontractorOnly = $user->hasRole('Pemohon / Subkontraktor')
            && ! $user->hasAnyRole(['Administrator', 'HSSE', 'SPV Area Kerja']);

        $permits = Permit::with(['permitType', 'company', 'area', 'applicant'])
            ->when($isSubcontractorOnly, fn ($q) => $q->where('applicant_id', $user->id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->permit_type_id, fn ($q, $t) => $q->where('permit_type_id', $t))
            ->when($request->area_id, fn ($q, $a) => $q->where('area_id', $a))
            ->when($request->q, fn ($q, $s) => $q->where('permit_number', 'like', "%{$s}%")->orWhere('work_title', 'like', "%{$s}%"))
            ->latest()->paginate(15)->withQueryString();

        $permitTypes = PermitType::where('is_active', true)->get();
        $areas = Area::where('is_active', true)->get();

        return view('permits.index', compact('permits', 'permitTypes', 'areas'));
    }

    public function create(Request $request): View
    {
        $permitTypes = PermitType::where('is_active', true)->with(['templates' => fn ($q) => $q->where('is_active', true)->with(['sections.fields', 'checklistItems'])])->get();
        $selectedTypeId = $request->integer('permit_type_id') ?: ($permitTypes->first()?->id);
        $selectedTemplate = PermitFormTemplate::where('permit_type_id', $selectedTypeId)
            ->where('is_active', true)
            ->with(['sections.fields', 'checklistItems'])
            ->first();

        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $areas = Area::where('is_active', true)->with('locations')->orderBy('name')->get();
        $workTypes = WorkType::where('is_active', true)->orderBy('name')->get();
        $jsas = Jsa::where('status', 'Disetujui')->orderByDesc('id')->get();
        $hiras = Hira::where('status', 'Disetujui')->orderByDesc('id')->get();
        $workers = Worker::where('is_active', true)->with('company')->orderBy('name')->get();
        $equipmentList = Equipment::where('status', '!=', 'retired')->orderBy('name')->get();
        $jobOwners = User::where('is_active', true)->orderBy('name')->get();
        $generalPermits = Permit::whereHas('permitType', fn ($q) => $q->where('category', 'general'))
            ->whereNotIn('status', ['Ditutup', 'Ditolak', 'Kedaluwarsa'])
            ->latest()->get();

        return view('permits.create', compact(
            'permitTypes', 'selectedTypeId', 'selectedTemplate', 'companies', 'areas',
            'workTypes', 'jsas', 'hiras', 'workers', 'equipmentList', 'jobOwners', 'generalPermits'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'permit_type_id' => 'required|exists:permit_types,id',
            'template_id' => 'nullable|exists:permit_form_templates,id',
            'parent_permit_id' => 'nullable|exists:permits,id',
            'project_reference' => 'nullable|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'area_id' => 'required|exists:areas,id',
            'location_id' => 'nullable|exists:locations,id',
            'exact_location' => 'nullable|string|max:255',
            'work_type_id' => 'nullable|exists:work_types,id',
            'jsa_id' => 'nullable|exists:jsas,id',
            'hira_id' => 'nullable|exists:hiras,id',
            'vendor_pic_name' => 'required|string|max:255',
            'vendor_supervisor_name' => 'nullable|string|max:255',
            'user_department' => 'nullable|string|max:255',
            'job_owner_id' => 'nullable|exists:users,id',
            'work_title' => 'required|string|max:255',
            'work_description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'work_classifications' => 'nullable|array',
            'ppe_facilities' => 'nullable|array',
            'worker_ids' => 'nullable|array',
            'equipment_ids' => 'nullable|array',
            'pic_declaration_accepted' => 'nullable|boolean',
            'checklist' => 'nullable|array',
            'fields' => 'nullable|array',
            'attachment' => 'nullable|file|max:5120|mimes:pdf,jpg,jpeg,png',
            'submit_now' => 'nullable|boolean',
        ]);

        // BR-07: JSA/HIRA must be approved if attached
        if (! empty($data['jsa_id']) && Jsa::find($data['jsa_id'])?->status !== 'Disetujui') {
            return back()->withInput()->withErrors(['jsa_id' => 'JSA yang dipilih belum berstatus Disetujui.']);
        }
        if (! empty($data['hira_id']) && Hira::find($data['hira_id'])?->status !== 'Disetujui') {
            return back()->withInput()->withErrors(['hira_id' => 'HIRA yang dipilih belum berstatus Disetujui.']);
        }

        // BR-03: If submitting now, check required declarations & WorkType requirements
        $submitNow = $request->boolean('submit_now');
        if ($submitNow) {
            if (! $request->boolean('pic_declaration_accepted')) {
                return back()->withInput()->withErrors(['pic_declaration_accepted' => 'Deklarasi PIC wajib disetujui sebelum mengajukan permit.']);
            }
            if (! empty($data['work_type_id'])) {
                $wt = WorkType::find($data['work_type_id']);
                if ($wt?->requires_jsa && empty($data['jsa_id'])) {
                    return back()->withInput()->withErrors(['jsa_id' => "Jenis pekerjaan {$wt->name} mewajibkan JSA yang disetujui."]);
                }
                if ($wt?->requires_hira && empty($data['hira_id'])) {
                    return back()->withInput()->withErrors(['hira_id' => "Jenis pekerjaan {$wt->name} mewajibkan HIRA yang disetujui."]);
                }
            }
        }

        $permit = DB::transaction(function () use ($data, $request, $submitNow) {
            $permitType = PermitType::findOrFail($data['permit_type_id']);
            $prefix = strtoupper(substr($permitType->code, 0, 3));
            $number = "PTW-{$prefix}-" . now()->format('Ymd') . '-' . str_pad((string) (Permit::count() + 1), 4, '0', STR_PAD_LEFT);

            $permit = Permit::create([
                'permit_number' => $number,
                'permit_type_id' => $data['permit_type_id'],
                'template_id' => $data['template_id'] ?? null,
                'parent_permit_id' => $data['parent_permit_id'] ?? null,
                'project_reference' => $data['project_reference'] ?? null,
                'company_id' => $data['company_id'],
                'area_id' => $data['area_id'],
                'location_id' => $data['location_id'] ?? null,
                'exact_location' => $data['exact_location'] ?? null,
                'work_type_id' => $data['work_type_id'] ?? null,
                'jsa_id' => $data['jsa_id'] ?? null,
                'hira_id' => $data['hira_id'] ?? null,
                'applicant_id' => $request->user()->id,
                'vendor_pic_name' => $data['vendor_pic_name'],
                'vendor_supervisor_name' => $data['vendor_supervisor_name'] ?? null,
                'user_department' => $data['user_department'] ?? null,
                'job_owner_id' => $data['job_owner_id'] ?? null,
                'work_title' => $data['work_title'],
                'work_description' => $data['work_description'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'start_time' => $data['start_time'] ?? null,
                'end_time' => $data['end_time'] ?? null,
                'work_classifications' => $data['work_classifications'] ?? [],
                'ppe_facilities' => $data['ppe_facilities'] ?? [],
                'pic_declaration_accepted' => $request->boolean('pic_declaration_accepted'),
                'pic_declaration_name' => $request->boolean('pic_declaration_accepted') ? $data['vendor_pic_name'] : null,
                'pic_declaration_at' => $request->boolean('pic_declaration_accepted') ? now() : null,
                'status' => $submitNow ? 'Diajukan' : 'Draft',
            ]);

            if (! empty($data['parent_permit_id'])) {
                DB::table('permit_related_permits')->insertOrIgnore([
                    'general_permit_id' => $data['parent_permit_id'],
                    'special_permit_id' => $permit->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (! empty($data['worker_ids'])) {
                foreach ($data['worker_ids'] as $wid) {
                    $permit->workers()->attach($wid, ['role_in_work' => 'Pekerja']);
                }
            }

            if (! empty($data['equipment_ids'])) {
                foreach ($data['equipment_ids'] as $eid) {
                    $permit->equipment()->attach($eid);
                }
            }

            foreach ($data['checklist'] ?? [] as $itemId => $ans) {
                $permit->checklistAnswers()->create([
                    'checklist_item_id' => $itemId,
                    'answer' => $ans['answer'] ?? 'Yes',
                    'notes' => $ans['notes'] ?? null,
                ]);
            }

            foreach ($data['fields'] ?? [] as $fieldKey => $fieldVal) {
                $permit->formSubmissions()->create([
                    'field_key' => $fieldKey,
                    'field_value' => is_array($fieldVal) ? implode(', ', $fieldVal) : $fieldVal,
                ]);
            }

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $path = $file->store('permits/attachments', 'public');
                $permit->attachments()->create([
                    'document_type' => 'supporting',
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'uploaded_by' => $request->user()->id,
                ]);
            }

            return $permit;
        });

        AuditLogService::log('permit', 'create', "Membuat Permit {$permit->permit_number} ({$permit->status})", $permit);

        if ($submitNow) {
            foreach (User::role('HSSE')->get() as $hsse) {
                $hsse->notify(new HsseNotification(
                    'Pengajuan Permit Baru',
                    "Permit {$permit->permit_number} ({$permit->work_title}) menunggu review HSSE.",
                    'permit',
                    route('permits.show', $permit)
                ));
            }
        }

        return redirect()->route('permits.show', $permit)->with('success', "Permit {$permit->permit_number} berhasil disimpan.");
    }

    public function show(Permit $permit): View
    {
        $permit->load([
            'permitType', 'template', 'parentPermit', 'relatedSpecialPermits.permitType',
            'company', 'area', 'location', 'workType', 'jsa', 'hira',
            'applicant', 'jobOwner', 'workers.certifications', 'equipment',
            'checklistAnswers.item', 'formSubmissions', 'attachments',
            'approvals.approver', 'signatures', 'revisions.requester',
            'extensions.requester', 'gasReadings', 'monitoringLogs.logger',
        ]);

        return view('permits.show', compact('permit'));
    }

    public function submit(Request $request, Permit $permit): RedirectResponse
    {
        abort_unless(in_array($permit->status, ['Draft', 'Perlu Revisi']), 403);

        if ($permit->permitType->requires_gas_test && $permit->gasReadings()->count() === 0) {
            return back()->with('error', 'Permit Ruang Terbatas memerlukan pencatatan pengukuran gas awal sebelum diajukan.');
        }

        $permit->update(['status' => 'Diajukan']);
        $permit->revisions()->whereNull('resolved_at')->update(['resolved_at' => now()]);
        AuditLogService::log('permit', 'submit', "Mengajukan Permit {$permit->permit_number} ke HSSE", $permit);

        foreach (User::role('HSSE')->get() as $hsse) {
            $hsse->notify(new HsseNotification('Pengajuan Permit', "Permit {$permit->permit_number} siap direview.", 'permit', route('permits.show', $permit)));
        }

        return back()->with('success', 'Permit berhasil diajukan untuk review HSSE.');
    }

    public function reviewHsse(Request $request, Permit $permit): RedirectResponse
    {
        $data = $request->validate([
            'decision' => 'required|in:approved,revision,rejected',
            'comments' => 'nullable|string',
        ]);

        if ($data['decision'] === 'approved' && $this->permitService->hasBlockingChecklistNo($permit)) {
            return back()->with('error', 'Tidak dapat menyetujui permit karena terdapat item checklist wajib yang dijawab "No".');
        }

        $spvApprovalRequired = (bool) Setting::getValue('spv_mandatory_approval', true);

        $newStatus = match ($data['decision']) {
            'approved' => $spvApprovalRequired ? 'Menunggu SPV' : 'Aktif',
            'revision' => 'Perlu Revisi',
            'rejected' => 'Ditolak',
        };

        DB::transaction(function () use ($permit, $data, $newStatus, $request) {
            $user = $request->user();
            $permit->approvals()->create([
                'stage' => 'hsse_review',
                'approver_id' => $user->id,
                'role_name' => 'HSSE',
                'decision' => $data['decision'],
                'comments' => $data['comments'] ?? null,
                'decided_at' => now(),
            ]);

            if ($data['decision'] === 'approved') {
                $permit->signatures()->create([
                    'user_id' => $user->id,
                    'role_name' => 'HSSE',
                    'signer_name' => $user->name,
                    'signed_at' => now(),
                    'signature_hash' => hash('sha256', $permit->permit_number . '|' . $user->id . '|' . now()->toIso8601String()),
                ]);
            } elseif ($data['decision'] === 'revision') {
                $permit->revisions()->create([
                    'revision_number' => $permit->revisions()->count() + 1,
                    'requested_by' => $user->id,
                    'notes' => $data['comments'] ?? 'Perlu perbaikan.',
                ]);
            }

            $permit->update([
                'status' => $newStatus,
                'issued_at' => $newStatus === 'Aktif' ? now() : $permit->issued_at,
            ]);
        });

        if ($newStatus === 'Aktif') {
            $this->permitService->generatePdf($permit);
            $this->permitService->syncToDailyWorkPlan($permit);
        } elseif ($newStatus === 'Menunggu SPV' && $permit->area?->supervisor) {
            $permit->area->supervisor->notify(new HsseNotification(
                'Permit Menunggu Persetujuan SPV',
                "Permit {$permit->permit_number} telah disetujui HSSE dan menunggu persetujuan SPV Area.",
                'permit',
                route('permits.show', $permit)
            ));
        }

        AuditLogService::log('permit', 'hsse_' . $data['decision'], "Review HSSE Permit {$permit->permit_number}: {$newStatus}", $permit);

        return back()->with('success', "Keputusan HSSE ({$newStatus}) berhasil disimpan.");
    }

    public function approveSpv(Request $request, Permit $permit): RedirectResponse
    {
        abort_unless($permit->status === 'Menunggu SPV', 403);
        $data = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'comments' => 'nullable|string',
        ]);

        // Check related special permits before activating general permit (Section 20)
        if ($data['decision'] === 'approved') {
            $unapprovedSpecial = $permit->relatedSpecialPermits()
                ->whereNotIn('status', ['Disetujui HSSE', 'Aktif'])
                ->exists();
            if ($unapprovedSpecial) {
                return back()->with('error', 'Seluruh permit khusus yang terhubung harus disetujui terlebih dahulu sebelum permit utama diaktifkan.');
            }
        }

        $newStatus = $data['decision'] === 'approved' ? 'Aktif' : 'Ditolak';

        DB::transaction(function () use ($permit, $data, $newStatus, $request) {
            $user = $request->user();
            $permit->approvals()->create([
                'stage' => 'spv_area',
                'approver_id' => $user->id,
                'role_name' => 'SPV Area Kerja',
                'decision' => $data['decision'],
                'comments' => $data['comments'] ?? null,
                'decided_at' => now(),
            ]);

            if ($data['decision'] === 'approved') {
                $permit->signatures()->create([
                    'user_id' => $user->id,
                    'role_name' => 'SPV Area Kerja',
                    'signer_name' => $user->name,
                    'signed_at' => now(),
                    'signature_hash' => hash('sha256', $permit->permit_number . '|' . $user->id . '|' . now()->toIso8601String()),
                ]);
            }

            $permit->update([
                'status' => $newStatus,
                'issued_at' => $newStatus === 'Aktif' ? now() : null,
            ]);
        });

        if ($newStatus === 'Aktif') {
            $this->permitService->generatePdf($permit);
            $this->permitService->syncToDailyWorkPlan($permit);
        }

        AuditLogService::log('permit', 'spv_' . $data['decision'], "Persetujuan SPV Permit {$permit->permit_number}: {$newStatus}", $permit);

        return back()->with('success', "Status Permit diperbarui menjadi {$newStatus}.");
    }

    public function storeGasReading(Request $request, Permit $permit): RedirectResponse
    {
        $data = $request->validate([
            'reading_phase' => 'required|in:initial,periodic,post_suspend',
            'o2_percent' => 'required|numeric|min:0|max:100',
            'lel_percent' => 'required|numeric|min:0|max:100',
            'co_ppm' => 'required|numeric|min:0',
            'h2s_ppm' => 'required|numeric|min:0',
            'instrument_model' => 'nullable|string|max:255',
            'instrument_serial' => 'nullable|string|max:255',
            'instrument_calibrated_date' => 'nullable|date',
            'tester_name' => 'required|string|max:255',
            'action_taken' => 'nullable|string',
        ]);

        $eval = $this->permitService->evaluateGasSafety(
            (float) $data['o2_percent'],
            (float) $data['lel_percent'],
            (float) $data['co_ppm'],
            (float) $data['h2s_ppm']
        );

        $permit->gasReadings()->create([
            ...$data,
            'measured_at' => now(),
            'tester_user_id' => $request->user()->id,
            'is_safe' => $eval['is_safe'],
        ]);

        AuditLogService::log('permit', 'gas_reading', "Pengukuran gas Permit {$permit->permit_number}: " . ($eval['is_safe'] ? 'AMAN' : 'TIDAK AMAN'), $permit);

        // BR-06: Unsafe reading triggers Suspend & escalation to HSSE
        if (! $eval['is_safe'] && $permit->status === 'Aktif') {
            $this->permitService->suspendPermit($permit, $request->user(), 'Hasil pengukuran gas tidak aman: ' . implode('; ', $eval['issues']));
            return back()->with('error', 'PERINGATAN: Hasil pengukuran gas TIDAK AMAN! Permit otomatis di-SUSPEND dan dieskalasikan ke HSSE.');
        }

        return back()->with('success', 'Hasil pengukuran gas berhasil dicatat.');
    }

    public function requestExtension(Request $request, Permit $permit): RedirectResponse
    {
        $data = $request->validate([
            'new_end_date' => 'required|date|after_or_equal:' . $permit->end_date->toDateString(),
            'new_end_time' => 'nullable',
            'reason' => 'required|string',
        ]);

        $permit->extensions()->create([
            'requested_by' => $request->user()->id,
            'old_end_date' => $permit->end_date,
            'old_end_time' => $permit->end_time,
            'new_end_date' => $data['new_end_date'],
            'new_end_time' => $data['new_end_time'] ?? $permit->end_time,
            'reason' => $data['reason'],
        ]);

        AuditLogService::log('permit', 'request_extension', "Mengajukan perpanjangan Permit {$permit->permit_number}", $permit);
        return back()->with('success', 'Permintaan perpanjangan permit berhasil diajukan.');
    }

    public function decideExtension(Request $request, Permit $permit, PermitExtension $extension): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'decision_notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($permit, $extension, $data, $request) {
            $extension->update([
                'status' => $data['status'],
                'approved_by' => $request->user()->id,
                'decided_at' => now(),
                'decision_notes' => $data['decision_notes'] ?? null,
            ]);

            if ($data['status'] === 'approved') {
                $permit->update([
                    'end_date' => $extension->new_end_date,
                    'end_time' => $extension->new_end_time,
                ]);
            }
        });

        AuditLogService::log('permit', 'decide_extension', "Keputusan perpanjangan Permit {$permit->permit_number}: {$data['status']}", $permit);
        return back()->with('success', 'Keputusan perpanjangan permit berhasil disimpan.');
    }

    public function close(Request $request, Permit $permit): RedirectResponse
    {
        $data = $request->validate(['closure_notes' => 'required|string']);
        abort_unless(in_array($permit->status, ['Aktif', 'Menunggu Penutupan', 'Suspend']), 403);

        DB::transaction(function () use ($permit, $data, $request) {
            $permit->update([
                'status' => 'Ditutup',
                'closed_at' => now(),
                'closure_notes' => $data['closure_notes'],
                'closed_by' => $request->user()->id,
            ]);
            $permit->approvals()->create([
                'stage' => 'closure',
                'approver_id' => $request->user()->id,
                'role_name' => $request->user()->getRoleNames()->first() ?? 'HSSE',
                'decision' => 'closed',
                'comments' => $data['closure_notes'],
                'decided_at' => now(),
            ]);
        });

        $this->permitService->generatePdf($permit);
        AuditLogService::log('permit', 'close', "Menutup Permit {$permit->permit_number}", $permit);

        return back()->with('success', "Permit {$permit->permit_number} telah ditutup.");
    }

    public function downloadPdf(Permit $permit): BinaryFileResponse
    {
        abort_unless($permit->canGeneratePdf(), 403, 'PDF hanya dapat diterbitkan setelah persetujuan selesai (AC-04).');

        if (! $permit->pdf_path || ! Storage::disk('public')->exists($permit->pdf_path)) {
            $this->permitService->generatePdf($permit);
        }

        return response()->file(Storage::disk('public')->path($permit->pdf_path));
    }
}
