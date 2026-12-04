<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\CorrectiveAction;
use App\Models\Finding;
use App\Models\Inspection;
use App\Models\InspectionAsset;
use App\Models\InspectionTemplate;
use App\Models\InspectionType;
use App\Models\User;
use App\Models\Worker;
use App\Notifications\HsseNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InspectionController extends Controller
{
    public function index(Request $request): View
    {
        $inspections = Inspection::with(['inspectionType', 'template', 'asset', 'area', 'inspector'])
            ->when($request->inspection_type_id, fn ($q, $t) => $q->where('inspection_type_id', $t))
            ->when($request->area_id, fn ($q, $a) => $q->where('area_id', $a))
            ->when($request->q, fn ($q, $s) => $q->where('inspection_number', 'like', "%{$s}%"))
            ->latest('inspection_date')->paginate(15)->withQueryString();

        $types = InspectionType::where('is_active', true)->orderBy('name')->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();

        return view('inspections.index', compact('inspections', 'types', 'areas'));
    }

    public function create(Request $request): View
    {
        $types = InspectionType::where('is_active', true)->orderBy('name')->get();
        $selectedTypeId = $request->integer('inspection_type_id') ?: $types->first()?->id;
        $template = InspectionTemplate::where('inspection_type_id', $selectedTypeId)
            ->where('is_active', true)
            ->with('items')
            ->first();
        $assets = InspectionAsset::where('inspection_type_id', $selectedTypeId)->where('is_active', true)->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $workers = Worker::where('is_active', true)->orderBy('name')->get();
        $pics = User::where('is_active', true)->orderBy('name')->get();

        return view('inspections.create', compact('types', 'selectedTypeId', 'template', 'assets', 'areas', 'workers', 'pics'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'inspection_type_id' => 'required|exists:inspection_types,id',
            'template_id' => 'required|exists:inspection_templates,id',
            'inspection_asset_id' => 'nullable|exists:inspection_assets,id',
            'area_id' => 'nullable|exists:areas,id',
            'inspection_date' => 'required|date',
            'period_label' => 'nullable|string|max:50',
            'operator_worker_id' => 'nullable|exists:workers,id',
            'operator_name' => 'nullable|string|max:255',
            'sio_number' => 'nullable|string|max:100',
            'sio_expiry_date' => 'nullable|date',
            'hm_km' => 'nullable|string|max:50',
            'overall_result' => 'required|in:Layak,Layak dengan Catatan,Tidak Layak',
            'notes' => 'nullable|string',
            'results' => 'required|array|min:1',
            'results.*.result' => 'required|string|max:30',
            'results.*.notes' => 'nullable|string',
            'photo' => 'nullable|image|max:5120',
            'create_finding' => 'nullable|boolean',
            'finding_title' => 'required_if:create_finding,1|nullable|string|max:255',
            'finding_description' => 'required_if:create_finding,1|nullable|string',
            'finding_priority' => 'required_if:create_finding,1|nullable|in:Low,Medium,High,Critical',
            'ca_description' => 'required_if:create_finding,1|nullable|string',
            'ca_pic_user_id' => 'required_if:create_finding,1|nullable|exists:users,id',
            'ca_due_date' => 'required_if:create_finding,1|nullable|date',
        ]);

        $inspection = DB::transaction(function () use ($data, $request) {
            $hasFindings = $request->boolean('create_finding');
            $num = 'INSP-' . now()->format('Ymd') . '-' . str_pad((string) (Inspection::count() + 1), 4, '0', STR_PAD_LEFT);

            $inspection = Inspection::create([
                'inspection_number' => $num,
                'inspection_type_id' => $data['inspection_type_id'],
                'template_id' => $data['template_id'],
                'inspection_asset_id' => $data['inspection_asset_id'] ?? null,
                'area_id' => $data['area_id'] ?? null,
                'inspection_date' => $data['inspection_date'],
                'period_label' => $data['period_label'] ?? null,
                'inspector_id' => $request->user()->id,
                'operator_worker_id' => $data['operator_worker_id'] ?? null,
                'operator_name' => $data['operator_name'] ?? null,
                'sio_number' => $data['sio_number'] ?? null,
                'sio_expiry_date' => $data['sio_expiry_date'] ?? null,
                'hm_km' => $data['hm_km'] ?? null,
                'overall_result' => $data['overall_result'],
                'has_findings' => $hasFindings,
                'notes' => $data['notes'] ?? null,
                'status' => 'Selesai',
            ]);

            foreach ($data['results'] as $itemId => $res) {
                $inspection->results()->create([
                    'template_item_id' => $itemId,
                    'result' => $res['result'],
                    'notes' => $res['notes'] ?? null,
                ]);
            }

            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $path = $file->store('inspections/photos', 'public');
                $inspection->attachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'uploaded_by' => $request->user()->id,
                ]);
            }

            if ($hasFindings) {
                $finding = Finding::create([
                    'finding_number' => 'FND-' . now()->format('Ymd') . '-' . str_pad((string) (Finding::count() + 1), 4, '0', STR_PAD_LEFT),
                    'source_type' => 'inspection',
                    'inspection_id' => $inspection->id,
                    'area_id' => $data['area_id'] ?? null,
                    'title' => $data['finding_title'],
                    'description' => $data['finding_description'],
                    'priority' => $data['finding_priority'],
                    'status' => 'Assigned',
                    'reported_by' => $request->user()->id,
                ]);

                $ca = CorrectiveAction::create([
                    'finding_id' => $finding->id,
                    'action_number' => 'CA-' . now()->format('Ymd') . '-' . str_pad((string) (CorrectiveAction::count() + 1), 4, '0', STR_PAD_LEFT),
                    'action_description' => $data['ca_description'],
                    'pic_user_id' => $data['ca_pic_user_id'],
                    'due_date' => $data['ca_due_date'],
                    'status' => 'Assigned',
                ]);

                $pic = User::find($data['ca_pic_user_id']);
                $pic?->notify(new HsseNotification(
                    'Penugasan Corrective Action',
                    "Anda ditugaskan menyelesaikan {$ca->action_number} sebelum {$ca->due_date->format('d/m/Y')}.",
                    'finding',
                    route('findings.show', $finding),
                    'warning'
                ));
            }

            return $inspection;
        });

        AuditLogService::log('inspection', 'create', "Mencatat inspeksi {$inspection->inspection_number} ({$inspection->overall_result})", $inspection);

        return redirect()->route('inspections.show', $inspection)->with('success', "Inspeksi {$inspection->inspection_number} berhasil disimpan.");
    }

    public function show(Inspection $inspection): View
    {
        $inspection->load(['inspectionType', 'template', 'asset.inspections', 'area', 'inspector', 'operator', 'results.templateItem', 'attachments', 'findings.correctiveActions.pic']);
        return view('inspections.show', compact('inspection'));
    }
}
