<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\CorrectiveAction;
use App\Models\Finding;
use App\Models\User;
use App\Notifications\HsseNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FindingController extends Controller
{
    public function index(Request $request): View
    {
        $findings = Finding::with(['area', 'inspection', 'safetyObservation', 'correctiveActions.pic'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->priority, fn ($q, $p) => $q->where('priority', $p))
            ->when($request->area_id, fn ($q, $a) => $q->where('area_id', $a))
            ->latest()->paginate(15)->withQueryString();

        $areas = Area::where('is_active', true)->orderBy('name')->get();

        return view('findings.index', compact('findings', 'areas'));
    }

    public function show(Finding $finding): View
    {
        $finding->load(['area', 'inspection', 'safetyObservation', 'reporter', 'correctiveActions.pic', 'correctiveActions.verifier', 'correctiveActions.updates.user']);
        return view('findings.show', compact('finding'));
    }

    public function updateProgress(Request $request, CorrectiveAction $correctiveAction): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:In Progress,Submitted for Verification',
            'completion_notes' => 'required|string',
            'evidence' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf',
        ]);

        DB::transaction(function () use ($correctiveAction, $data, $request) {
            $oldStatus = $correctiveAction->status;
            $path = $correctiveAction->evidence_path;
            if ($request->hasFile('evidence')) {
                $path = $request->file('evidence')->store('corrective-actions/evidence', 'public');
            }

            $correctiveAction->update([
                'status' => $data['status'],
                'completion_notes' => $data['completion_notes'],
                'evidence_path' => $path,
                'submitted_at' => $data['status'] === 'Submitted for Verification' ? now() : $correctiveAction->submitted_at,
            ]);

            $correctiveAction->finding->update(['status' => $data['status']]);

            $correctiveAction->updates()->create([
                'user_id' => $request->user()->id,
                'status_from' => $oldStatus,
                'status_to' => $data['status'],
                'notes' => $data['completion_notes'],
                'attachment_path' => $path,
            ]);
        });

        AuditLogService::log('finding', 'ca_progress', "Update progres CA {$correctiveAction->action_number}: {$data['status']}", $correctiveAction);

        if ($data['status'] === 'Submitted for Verification') {
            foreach (User::role('HSSE')->get() as $hsse) {
                $hsse->notify(new HsseNotification('Verifikasi Corrective Action', "CA {$correctiveAction->action_number} siap diverifikasi.", 'finding', route('findings.show', $correctiveAction->finding)));
            }
        }

        return back()->with('success', 'Progres tindakan perbaikan berhasil diperbarui.');
    }

    public function verify(Request $request, CorrectiveAction $correctiveAction): RedirectResponse
    {
        $data = $request->validate([
            'decision' => 'required|in:Closed,Rework',
            'verification_notes' => 'required|string',
        ]);

        DB::transaction(function () use ($correctiveAction, $data, $request) {
            $oldStatus = $correctiveAction->status;
            $correctiveAction->update([
                'status' => $data['decision'],
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'verification_notes' => $data['verification_notes'],
            ]);

            $correctiveAction->finding->update(['status' => $data['decision']]);

            $correctiveAction->updates()->create([
                'user_id' => $request->user()->id,
                'status_from' => $oldStatus,
                'status_to' => $data['decision'],
                'notes' => $data['verification_notes'],
            ]);
        });

        AuditLogService::log('finding', 'ca_verify', "Verifikasi CA {$correctiveAction->action_number}: {$data['decision']}", $correctiveAction);

        $correctiveAction->pic->notify(new HsseNotification(
            "Corrective Action {$data['decision']}",
            "CA {$correctiveAction->action_number} berstatus {$data['decision']}.",
            'finding',
            route('findings.show', $correctiveAction->finding),
            $data['decision'] === 'Closed' ? 'success' : 'warning'
        ));

        return back()->with('success', "Corrective Action diverifikasi: {$data['decision']}.");
    }
}
