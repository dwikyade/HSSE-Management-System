<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\SafetyActivity;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SafetyActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = SafetyActivity::with(['area', 'pic', 'participants', 'attendances'])
            ->when($request->activity_type, fn ($q, $t) => $q->where('activity_type', $t))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('scheduled_start')->paginate(15)->withQueryString();

        return view('safety_activities.index', compact('activities'));
    }

    public function create(): View
    {
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $pics = User::where('is_active', true)->orderBy('name')->get();
        return view('safety_activities.create', compact('areas', 'pics'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'activity_type' => 'required|string|max:50',
            'area_id' => 'nullable|exists:areas,id',
            'location_detail' => 'nullable|string|max:255',
            'scheduled_start' => 'required|date',
            'scheduled_end' => 'nullable|date|after_or_equal:scheduled_start',
            'material_summary' => 'nullable|string',
            'pic_user_id' => 'required|exists:users,id',
            'participants_text' => 'nullable|string',
        ]);

        $activity = DB::transaction(function () use ($data) {
            $num = 'ACT-' . now()->format('Ymd') . '-' . str_pad((string) (SafetyActivity::count() + 1), 4, '0', STR_PAD_LEFT);
            $activity = SafetyActivity::create([
                'activity_number' => $num,
                'title' => $data['title'],
                'activity_type' => $data['activity_type'],
                'area_id' => $data['area_id'] ?? null,
                'location_detail' => $data['location_detail'] ?? null,
                'scheduled_start' => $data['scheduled_start'],
                'scheduled_end' => $data['scheduled_end'] ?? null,
                'material_summary' => $data['material_summary'] ?? null,
                'pic_user_id' => $data['pic_user_id'],
                'status' => 'Terjadwal',
            ]);

            if (! empty($data['participants_text'])) {
                $lines = preg_split('/\r\n|\r|\n/', trim($data['participants_text']));
                foreach ($lines as $line) {
                    $name = trim($line);
                    if ($name !== '') {
                        $activity->participants()->create(['participant_name' => $name]);
                    }
                }
            }

            return $activity;
        });

        AuditLogService::log('safety_activity', 'create', "Membuat Safety Activity {$activity->activity_number}", $activity);
        return redirect()->route('safety-activities.show', $activity)->with('success', 'Program Safety Activity berhasil dibuat.');
    }

    public function show(SafetyActivity $safetyActivity): View
    {
        $safetyActivity->load(['area', 'pic', 'participants.attendance', 'documents', 'evaluations.evaluator']);
        return view('safety_activities.show', compact('safetyActivity'));
    }

    public function saveAttendance(Request $request, SafetyActivity $safetyActivity): RedirectResponse
    {
        $data = $request->validate([
            'attendance' => 'required|array',
            'attendance.*' => 'in:Hadir,Tidak Hadir,Izin',
            'status' => 'nullable|in:Draft,Terjadwal,Berlangsung,Selesai,Dibatalkan',
        ]);

        DB::transaction(function () use ($safetyActivity, $data) {
            foreach ($data['attendance'] as $participantId => $attStatus) {
                $safetyActivity->attendances()->updateOrCreate(
                    ['activity_participant_id' => $participantId],
                    ['attendance_status' => $attStatus, 'checked_in_at' => now()]
                );
            }
            if (! empty($data['status'])) {
                $safetyActivity->update(['status' => $data['status']]);
            }
        });

        AuditLogService::log('safety_activity', 'attendance', "Mencatat kehadiran Safety Activity {$safetyActivity->activity_number}", $safetyActivity);
        return back()->with('success', 'Kehadiran peserta berhasil disimpan.');
    }

    public function storeDocument(Request $request, SafetyActivity $safetyActivity): RedirectResponse
    {
        $data = $request->validate([
            'document_type' => 'required|in:materi,dokumentasi,daftar_hadir',
            'file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png,ppt,pptx,doc,docx',
        ]);
        $file = $request->file('file');
        $path = $file->store('safety-activities/docs', 'public');
        $safetyActivity->documents()->create([
            'document_type' => $data['document_type'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Dokumentasi kegiatan berhasil diunggah.');
    }

    public function storeEvaluation(Request $request, SafetyActivity $safetyActivity): RedirectResponse
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'summary' => 'required|string',
            'recommendations' => 'nullable|string',
        ]);
        $safetyActivity->evaluations()->create([
            ...$data,
            'evaluator_id' => $request->user()->id,
        ]);
        $safetyActivity->update(['status' => 'Selesai']);
        AuditLogService::log('safety_activity', 'evaluate', "Mengisi evaluasi Safety Activity {$safetyActivity->activity_number}", $safetyActivity);
        return back()->with('success', 'Evaluasi kegiatan berhasil disimpan.');
    }
}
