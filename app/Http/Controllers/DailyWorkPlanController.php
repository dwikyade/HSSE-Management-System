<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Company;
use App\Models\DailyWorkPlan;
use App\Models\DailyWorkPlanItem;
use App\Models\Permit;
use App\Models\WorkType;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyWorkPlanController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input('date', now()->toDateString());
        $areaId = $request->integer('area_id') ?: null;
        $status = $request->input('status');

        $plans = DailyWorkPlan::with(['area', 'items.permit', 'items.company', 'items.workType'])
            ->whereDate('plan_date', $date)
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('area_id')
            ->get();

        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $workTypes = WorkType::where('is_active', true)->orderBy('name')->get();
        $activePermits = Permit::whereIn('status', ['Aktif', 'Disetujui HSSE', 'Menunggu SPV'])->orderByDesc('id')->get();

        return view('daily_work_plans.index', compact('plans', 'date', 'areaId', 'status', 'areas', 'companies', 'workTypes', 'activePermits'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plan_date' => 'required|date',
            'area_id' => 'required|exists:areas,id',
            'permit_id' => 'nullable|exists:permits,id',
            'company_id' => 'nullable|exists:companies,id',
            'work_type_id' => 'nullable|exists:work_types,id',
            'job_title' => 'required|string|max:255',
            'pic_name' => 'nullable|string|max:255',
            'planned_workers_count' => 'required|integer|min:0',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'description' => 'nullable|string',
        ]);

        $plan = DailyWorkPlan::firstOrCreate(
            ['plan_date' => $data['plan_date'], 'area_id' => $data['area_id']],
            [
                'plan_number' => 'DWP-' . str_replace('-', '', $data['plan_date']) . '-A' . $data['area_id'],
                'created_by' => $request->user()->id,
                'status' => 'Direncanakan',
            ]
        );

        $item = $plan->items()->create([
            'permit_id' => $data['permit_id'] ?? null,
            'company_id' => $data['company_id'] ?? null,
            'work_type_id' => $data['work_type_id'] ?? null,
            'job_title' => $data['job_title'],
            'pic_name' => $data['pic_name'] ?? null,
            'planned_workers_count' => $data['planned_workers_count'],
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => 'Direncanakan',
        ]);

        AuditLogService::log('daily_work_plan', 'create_item', "Menambahkan rencana kerja '{$item->job_title}' pada {$data['plan_date']}", $item);

        return back()->with('success', 'Rencana kerja harian berhasil ditambahkan.');
    }

    public function updateItemStatus(Request $request, DailyWorkPlanItem $item): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:Draft,Direncanakan,Berlangsung,Selesai,Dibatalkan',
        ]);
        $item->update(['status' => $data['status']]);
        AuditLogService::log('daily_work_plan', 'update_status', "Status item '{$item->job_title}' diubah menjadi {$data['status']}", $item);
        return back()->with('success', 'Status pelaksanaan berhasil diperbarui.');
    }
}
