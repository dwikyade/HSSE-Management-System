<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Company;
use App\Models\Hira;
use App\Models\RiskMatrix;
use App\Models\User;
use App\Models\WorkType;
use App\Notifications\HsseNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HiraController extends Controller
{
    public function index(Request $request): View
    {
        $hiras = Hira::with(['workType', 'area', 'company', 'creator'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%")->orWhere('document_number', 'like', "%{$s}%"))
            ->latest()->paginate(15)->withQueryString();

        return view('hiras.index', compact('hiras'));
    }

    public function create(): View
    {
        $workTypes = WorkType::where('is_active', true)->orderBy('name')->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $matrix = RiskMatrix::where('is_active', true)->first();

        return view('hiras.create', compact('workTypes', 'areas', 'companies', 'matrix'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'work_type_id' => 'nullable|exists:work_types,id',
            'area_id' => 'nullable|exists:areas,id',
            'company_id' => 'nullable|exists:companies,id',
            'submit_now' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.activity' => 'required|string|max:255',
            'items.*.hazard' => 'required|string',
            'items.*.impact' => 'required|string',
            'items.*.initial_likelihood' => 'required|integer|min:1|max:5',
            'items.*.initial_severity' => 'required|integer|min:1|max:5',
            'items.*.control_type' => 'required|in:eliminasi,substitusi,rekayasa,administrasi,apd',
            'items.*.control_description' => 'required|string',
            'items.*.control_pic' => 'nullable|string|max:255',
            'items.*.residual_likelihood' => 'required|integer|min:1|max:5',
            'items.*.residual_severity' => 'required|integer|min:1|max:5',
        ]);

        $matrix = RiskMatrix::where('is_active', true)->firstOrFail();

        $hira = DB::transaction(function () use ($data, $matrix, $request) {
            $status = $request->boolean('submit_now') ? 'Diajukan' : 'Draft';
            $docNum = 'HIRA-' . now()->format('Ymd') . '-' . str_pad((string) (Hira::count() + 1), 4, '0', STR_PAD_LEFT);

            $hira = Hira::create([
                'document_number' => $docNum,
                'title' => $data['title'],
                'work_type_id' => $data['work_type_id'] ?? null,
                'area_id' => $data['area_id'] ?? null,
                'company_id' => $data['company_id'] ?? $request->user()->company_id,
                'risk_matrix_id' => $matrix->id,
                'created_by' => $request->user()->id,
                'status' => $status,
                'version' => 1,
            ]);

            foreach ($data['items'] as $idx => $itemData) {
                $initial = $matrix->calculateRisk((int) $itemData['initial_likelihood'], (int) $itemData['initial_severity']);
                $residual = $matrix->calculateRisk((int) $itemData['residual_likelihood'], (int) $itemData['residual_severity']);

                $item = $hira->items()->create([
                    'sort_order' => $idx + 1,
                    'activity' => $itemData['activity'],
                    'hazard' => $itemData['hazard'],
                    'impact' => $itemData['impact'],
                    'initial_likelihood' => $itemData['initial_likelihood'],
                    'initial_severity' => $itemData['initial_severity'],
                    'initial_risk_score' => $initial['score'],
                    'initial_risk_level' => $initial['level'],
                    'residual_likelihood' => $itemData['residual_likelihood'],
                    'residual_severity' => $itemData['residual_severity'],
                    'residual_risk_score' => $residual['score'],
                    'residual_risk_level' => $residual['level'],
                ]);

                $item->controls()->create([
                    'control_type' => $itemData['control_type'],
                    'description' => $itemData['control_description'],
                    'pic' => $itemData['control_pic'] ?? null,
                ]);
            }

            return $hira;
        });

        AuditLogService::log('hira', 'create', "Membuat HIRA {$hira->document_number} ({$hira->status})", $hira);

        if ($hira->status === 'Diajukan') {
            $hsseUsers = User::role('HSSE')->get();
            foreach ($hsseUsers as $hsse) {
                $hsse->notify(new HsseNotification(
                    'Pengajuan HIRA Baru',
                    "HIRA {$hira->document_number} menunggu review HSSE.",
                    'hira',
                    route('hiras.show', $hira)
                ));
            }
        }

        return redirect()->route('hiras.show', $hira)->with('success', 'Dokumen HIRA berhasil disimpan.');
    }

    public function show(Hira $hira): View
    {
        $hira->load(['workType', 'area', 'company', 'riskMatrix', 'creator', 'approver', 'items.controls', 'approvals.user']);
        return view('hiras.show', compact('hira'));
    }

    public function submit(Request $request, Hira $hira): RedirectResponse
    {
        abort_unless(in_array($hira->status, ['Draft', 'Perlu Revisi']), 403);
        $hira->update(['status' => 'Diajukan']);
        AuditLogService::log('hira', 'submit', "Mengajukan HIRA {$hira->document_number} ke HSSE", $hira);

        foreach (User::role('HSSE')->get() as $hsse) {
            $hsse->notify(new HsseNotification('Pengajuan HIRA', "HIRA {$hira->document_number} siap direview.", 'hira', route('hiras.show', $hira)));
        }

        return back()->with('success', 'HIRA berhasil diajukan ke HSSE.');
    }

    public function review(Request $request, Hira $hira): RedirectResponse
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

        DB::transaction(function () use ($hira, $data, $newStatus, $request) {
            $hira->approvals()->create([
                'user_id' => $request->user()->id,
                'role_name' => $request->user()->getRoleNames()->first() ?? 'HSSE',
                'decision' => $data['decision'],
                'comments' => $data['comments'] ?? null,
                'decided_at' => now(),
            ]);

            $hira->update([
                'status' => $newStatus,
                'approved_by' => $data['decision'] === 'approved' ? $request->user()->id : $hira->approved_by,
                'approved_at' => $data['decision'] === 'approved' ? now() : $hira->approved_at,
                'revision_notes' => $data['decision'] === 'revision' ? ($data['comments'] ?? '') : $hira->revision_notes,
            ]);
        });

        AuditLogService::log('hira', 'review_' . $data['decision'], "Review HIRA {$hira->document_number}: {$newStatus}", $hira);

        $hira->creator->notify(new HsseNotification(
            "HIRA {$newStatus}",
            "Dokumen HIRA {$hira->document_number} berstatus {$newStatus}.",
            'hira',
            route('hiras.show', $hira),
            $data['decision'] === 'approved' ? 'success' : 'warning'
        ));

        return back()->with('success', "Keputusan review HIRA ({$newStatus}) berhasil disimpan.");
    }
}
