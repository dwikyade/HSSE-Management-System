<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\CorrectiveAction;
use App\Models\Finding;
use App\Models\SafetyObservation;
use App\Models\User;
use App\Notifications\HsseNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SafetyObservationController extends Controller
{
    // Public form (no login required)
    public function publicCreate(): View
    {
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        return view('observations.public-create', compact('areas'));
    }

    public function publicStore(Request $request): RedirectResponse
    {
        // Honeypot anti-spam check
        if ($request->filled('website_url')) {
            abort(422, 'Permintaan tidak valid.');
        }

        $data = $request->validate([
            'reporter_name' => 'nullable|string|max:255',
            'reporter_contact' => 'nullable|string|max:100',
            'category' => 'required|in:Kondisi Tidak Aman,Perilaku Tidak Aman,Near Miss,Positif',
            'area_id' => 'nullable|exists:areas,id',
            'location_text' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $observation = DB::transaction(function () use ($data, $request) {
            $code = 'OBS-' . strtoupper(Str::random(6));
            $obs = SafetyObservation::create([
                'tracking_code' => $code,
                'reporter_name' => $data['reporter_name'] ?? 'Anonim',
                'reporter_contact' => $data['reporter_contact'] ?? null,
                'category' => $data['category'],
                'area_id' => $data['area_id'] ?? null,
                'location_text' => $data['location_text'],
                'description' => $data['description'],
                'observed_at' => now(),
                'status' => 'Baru',
                'submitter_ip' => $request->ip(),
            ]);

            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $path = $file->store('observations/photos', 'public');
                $obs->attachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }

            return $obs;
        });

        AuditLogService::log('observation', 'public_submit', "Laporan Safety Observation publik {$observation->tracking_code}", $observation);

        foreach (User::role('HSSE')->get() as $hsse) {
            $hsse->notify(new HsseNotification(
                'Safety Observation Baru',
                "Laporan {$observation->tracking_code} ({$observation->category}) di {$observation->location_text}.",
                'observation',
                route('observations.show', $observation),
                'warning'
            ));
        }

        return redirect()->route('public.observation.track', ['code' => $observation->tracking_code])
            ->with('success', "Laporan berhasil dikirim! Simpan kode pelacakan Anda: {$observation->tracking_code}");
    }

    public function publicTrack(Request $request): View
    {
        $code = trim((string) $request->input('code'));
        $observation = $code ? SafetyObservation::where('tracking_code', $code)->first() : null;
        return view('observations.public-track', compact('code', 'observation'));
    }

    // Internal HSSE queue
    public function index(Request $request): View
    {
        $observations = SafetyObservation::with(['area', 'reviewer'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->latest()->paginate(15)->withQueryString();

        return view('observations.index', compact('observations'));
    }

    public function show(SafetyObservation $observation): View
    {
        $observation->load(['area', 'reviewer', 'attachments', 'findings.correctiveActions.pic']);
        $pics = User::where('is_active', true)->orderBy('name')->get();
        return view('observations.show', compact('observation', 'pics'));
    }

    public function review(Request $request, SafetyObservation $observation): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:Ditinjau,Ditindaklanjuti,Selesai,Tidak Valid',
            'review_notes' => 'required|string',
            'create_finding' => 'nullable|boolean',
            'finding_priority' => 'required_if:create_finding,1|nullable|in:Low,Medium,High,Critical',
            'ca_description' => 'required_if:create_finding,1|nullable|string',
            'ca_pic_user_id' => 'required_if:create_finding,1|nullable|exists:users,id',
            'ca_due_date' => 'required_if:create_finding,1|nullable|date',
        ]);

        DB::transaction(function () use ($observation, $data, $request) {
            $observation->update([
                'status' => $data['status'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $data['review_notes'],
            ]);

            if ($request->boolean('create_finding')) {
                $finding = Finding::create([
                    'finding_number' => 'FND-' . now()->format('Ymd') . '-' . str_pad((string) (Finding::count() + 1), 4, '0', STR_PAD_LEFT),
                    'source_type' => 'safety_observation',
                    'safety_observation_id' => $observation->id,
                    'area_id' => $observation->area_id,
                    'title' => "Tindak Lanjut {$observation->tracking_code}: {$observation->category}",
                    'description' => $observation->description,
                    'priority' => $data['finding_priority'],
                    'status' => 'Assigned',
                    'reported_by' => $request->user()->id,
                ]);

                CorrectiveAction::create([
                    'finding_id' => $finding->id,
                    'action_number' => 'CA-' . now()->format('Ymd') . '-' . str_pad((string) (CorrectiveAction::count() + 1), 4, '0', STR_PAD_LEFT),
                    'action_description' => $data['ca_description'],
                    'pic_user_id' => $data['ca_pic_user_id'],
                    'due_date' => $data['ca_due_date'],
                    'status' => 'Assigned',
                ]);
            }
        });

        AuditLogService::log('observation', 'review', "Review Safety Observation {$observation->tracking_code}: {$data['status']}", $observation);

        return back()->with('success', 'Review Safety Observation berhasil disimpan.');
    }
}
