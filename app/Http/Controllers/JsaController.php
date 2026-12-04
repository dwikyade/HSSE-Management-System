<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Company;
use App\Models\Hira;
use App\Models\Jsa;
use App\Models\User;
use App\Models\WorkType;
use App\Notifications\HsseNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JsaController extends Controller
{
    public function index(Request $request): View
    {
        $jsas = Jsa::with(['workType', 'area', 'company', 'hira', 'creator'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%")->orWhere('document_number', 'like', "%{$s}%"))
            ->latest()->paginate(15)->withQueryString();

        return view('jsas.index', compact('jsas'));
    }

    public function create(): View
    {
        $workTypes = WorkType::where('is_active', true)->orderBy('name')->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $hiras = Hira::where('status', 'Disetujui')->orderByDesc('id')->get();

        return view('jsas.create', compact('workTypes', 'areas', 'companies', 'hiras'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'work_type_id' => 'nullable|exists:work_types,id',
            'area_id' => 'nullable|exists:areas,id',
            'company_id' => 'nullable|exists:companies,id',
            'hira_id' => 'nullable|exists:hiras,id',
            'submit_now' => 'nullable|boolean',
            'steps' => 'required|array|min:1',
            'steps.*.step_description' => 'required|string',
            'steps.*.hazard_description' => 'required|string',
            'steps.*.risk_level' => 'required|in:Low,Medium,High,Extreme',
            'steps.*.potential_impact' => 'nullable|string',
            'steps.*.control_measure' => 'required|string',
            'steps.*.responsible_person' => 'nullable|string|max:255',
        ]);

        $jsa = DB::transaction(function () use ($data, $request) {
            $status = $request->boolean('submit_now') ? 'Diajukan' : 'Draft';
            $docNum = 'JSA-' . now()->format('Ymd') . '-' . str_pad((string) (Jsa::count() + 1), 4, '0', STR_PAD_LEFT);

            $jsa = Jsa::create([
                'document_number' => $docNum,
                'title' => $data['title'],
                'work_type_id' => $data['work_type_id'] ?? null,
                'area_id' => $data['area_id'] ?? null,
                'company_id' => $data['company_id'] ?? $request->user()->company_id,
                'hira_id' => $data['hira_id'] ?? null,
                'created_by' => $request->user()->id,
                'status' => $status,
                'version' => 1,
            ]);

            foreach ($data['steps'] as $idx => $sData) {
                $step = $jsa->steps()->create([
                    'step_number' => $idx + 1,
                    'step_description' => $sData['step_description'],
                ]);
                $hazard = $step->hazards()->create([
                    'hazard_description' => $sData['hazard_description'],
                    'risk_level' => $sData['risk_level'],
                    'potential_impact' => $sData['potential_impact'] ?? null,
                ]);
                $hazard->controls()->create([
                    'control_measure' => $sData['control_measure'],
                    'responsible_person' => $sData['responsible_person'] ?? null,
                ]);
            }

            return $jsa;
        });

        AuditLogService::log('jsa', 'create', "Membuat JSA {$jsa->document_number} ({$jsa->status})", $jsa);

        if ($jsa->status === 'Diajukan') {
            foreach (User::role('HSSE')->get() as $hsse) {
                $hsse->notify(new HsseNotification('Pengajuan JSA Baru', "JSA {$jsa->document_number} menunggu review HSSE.", 'jsa', route('jsas.show', $jsa)));
            }
        }

        return redirect()->route('jsas.show', $jsa)->with('success', 'Dokumen JSA berhasil disimpan.');
    }

    public function show(Jsa $jsa): View
    {
        $jsa->load(['workType', 'area', 'company', 'hira', 'creator', 'approver', 'steps.hazards.controls', 'approvals.user']);
        return view('jsas.show', compact('jsa'));
    }

    public function submit(Request $request, Jsa $jsa): RedirectResponse
    {
        abort_unless(in_array($jsa->status, ['Draft', 'Perlu Revisi']), 403);
        $jsa->update(['status' => 'Diajukan']);
        AuditLogService::log('jsa', 'submit', "Mengajukan JSA {$jsa->document_number} ke HSSE", $jsa);

        foreach (User::role('HSSE')->get() as $hsse) {
            $hsse->notify(new HsseNotification('Pengajuan JSA', "JSA {$jsa->document_number} siap direview.", 'jsa', route('jsas.show', $jsa)));
        }

        return back()->with('success', 'JSA berhasil diajukan ke HSSE.');
    }

    public function review(Request $request, Jsa $jsa): RedirectResponse
    {
        $data = $request->validate([
            'decision' => 'required|in:approved,revision,rejected',
            'comments' => 'nullable|string',
        ]);

        $newStatus = match ($data['decision']) {
            'approved' => 'Disetujui',
            'revision' => 'Perlu Revisi',
            'rejected' => 'Ditolak',
        };

        DB::transaction(function () use ($jsa, $data, $newStatus, $request) {
            $jsa->approvals()->create([
                'user_id' => $request->user()->id,
                'role_name' => $request->user()->getRoleNames()->first() ?? 'HSSE',
                'decision' => $data['decision'],
                'comments' => $data['comments'] ?? null,
                'decided_at' => now(),
            ]);

            $jsa->update([
                'status' => $newStatus,
                'approved_by' => $data['decision'] === 'approved' ? $request->user()->id : $jsa->approved_by,
                'approved_at' => $data['decision'] === 'approved' ? now() : $jsa->approved_at,
                'revision_notes' => $data['decision'] === 'revision' ? ($data['comments'] ?? '') : $jsa->revision_notes,
            ]);
        });

        AuditLogService::log('jsa', 'review_' . $data['decision'], "Review JSA {$jsa->document_number}: {$newStatus}", $jsa);

        $jsa->creator->notify(new HsseNotification(
            "JSA {$newStatus}",
            "Dokumen JSA {$jsa->document_number} berstatus {$newStatus}.",
            'jsa',
            route('jsas.show', $jsa),
            $data['decision'] === 'approved' ? 'success' : 'warning'
        ));

        return back()->with('success', "Keputusan review JSA ({$newStatus}) berhasil disimpan.");
    }
}
