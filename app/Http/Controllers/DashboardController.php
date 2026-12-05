<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Company;
use App\Models\CorrectiveAction;
use App\Models\DailyWorkPlan;
use App\Models\Finding;
use App\Models\Inspection;
use App\Models\Permit;
use App\Models\PpeItem;
use App\Models\PpeRequest;
use App\Models\SafetyActivity;
use App\Models\SafetyObservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $areaId = $request->integer('area_id') ?: null;
        $companyId = $request->integer('company_id') ?: null;
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->endOfMonth()->toDateString());

        $user = $request->user();
        $isSubcontractorOnly = $user->hasRole('Pemohon / Subkontraktor')
            && ! $user->hasAnyRole(['Administrator', 'HSSE', 'SPV Area Kerja']);

        $permitBase = Permit::query()
            ->when($isSubcontractorOnly, fn ($q) => $q->where('applicant_id', $user->id))
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereBetween('start_date', [$dateFrom, $dateTo]);

        $permitStats = (clone $permitBase)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $activePermitsCount = Permit::where('status', 'Aktif')
            ->when($isSubcontractorOnly, fn ($q) => $q->where('applicant_id', $user->id))
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->count();

        $pendingReviewPermits = Permit::whereIn('status', ['Diajukan', 'Dalam Review HSSE', 'Menunggu SPV'])
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->count();

        $openFindingsCount = Finding::where('status', '!=', 'Closed')
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->count();

        $overdueCaCount = CorrectiveAction::where('status', '!=', 'Closed')
            ->whereDate('due_date', '<', now()->toDateString())
            ->count();

        $observationsNewCount = SafetyObservation::where('status', 'Baru')->count();
        $inspectionsCount = Inspection::whereBetween('inspection_date', [$dateFrom, $dateTo])
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->count();

        $activitiesCount = SafetyActivity::whereBetween('scheduled_start', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->count();

        $lowStockPpeCount = PpeItem::whereColumn('current_stock', '<=', 'minimum_stock')->where('is_active', true)->count();
        $pendingPpeRequests = PpeRequest::whereIn('status', ['Diajukan', 'Perlu Pengadaan'])->count();

        $todayWorkPlans = DailyWorkPlan::with(['area', 'items'])
            ->whereDate('plan_date', now()->toDateString())
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->get();

        $recentPermits = (clone $permitBase)
            ->with(['permitType', 'area', 'company', 'applicant'])
            ->latest()
            ->take(8)
            ->get();

        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();

        // Action-first items & real-question chart metrics for Dashboard UI
        $urgentObservations = SafetyObservation::with('area')
            ->where('status', 'Baru')
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->latest()
            ->take(5)
            ->get();

        $overdueCas = CorrectiveAction::with(['finding', 'pic'])
            ->where('status', '!=', 'Closed')
            ->when($areaId, fn ($q) => $q->whereHas('finding', fn ($fq) => $fq->where('area_id', $areaId)))
            ->whereDate('due_date', '<=', now()->addDays(2)->toDateString())
            ->orderBy('due_date')
            ->take(5)
            ->get();

        $actionPermits = Permit::with(['permitType', 'area'])
            ->when($isSubcontractorOnly, fn ($q) => $q->where('applicant_id', $user->id))
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->where(function ($q) {
                $q->whereIn('status', ['Diajukan', 'Dalam Review HSSE', 'Menunggu SPV', 'Suspend'])
                    ->orWhere(function ($q2) {
                        $q2->where('status', 'Aktif')
                            ->whereDate('end_date', '<=', now()->addDays(2)->toDateString());
                    });
            })
            ->orderBy('end_date')
            ->take(5)
            ->get();

        $rawCaStats = CorrectiveAction::query()
            ->when($areaId, fn ($q) => $q->whereHas('finding', fn ($fq) => $fq->where('area_id', $areaId)))
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $caStats = array_sum($rawCaStats) > 0
            ? array_merge([
                'Assigned' => 0,
                'In Progress' => 0,
                'Submitted for Verification' => 0,
                'Rework' => 0,
                'Closed' => 0,
            ], $rawCaStats)
            : [];

        $rawInspStats = Inspection::whereBetween('inspection_date', [$dateFrom, $dateTo])
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->select('overall_result', DB::raw('count(*) as total'))
            ->groupBy('overall_result')
            ->pluck('total', 'overall_result')
            ->toArray();

        $inspectionStats = array_sum($rawInspStats) > 0
            ? array_merge([
                'Layak' => 0,
                'Layak dengan Catatan' => 0,
                'Tidak Layak' => 0,
            ], $rawInspStats)
            : [];

        return view('dashboard', compact(
            'permitStats',
            'activePermitsCount',
            'pendingReviewPermits',
            'openFindingsCount',
            'overdueCaCount',
            'observationsNewCount',
            'inspectionsCount',
            'activitiesCount',
            'lowStockPpeCount',
            'pendingPpeRequests',
            'todayWorkPlans',
            'recentPermits',
            'areas',
            'companies',
            'areaId',
            'companyId',
            'dateFrom',
            'dateTo',
            'urgentObservations',
            'overdueCas',
            'actionPermits',
            'caStats',
            'inspectionStats'
        ));
    }
}
