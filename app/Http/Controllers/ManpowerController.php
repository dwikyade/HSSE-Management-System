<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Company;
use App\Models\Permit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManpowerController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->input('date_from', now()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        $areaId = $request->integer('area_id') ?: null;
        $companyId = $request->integer('company_id') ?: null;

        $permits = Permit::with(['workers.company', 'area', 'company', 'permitType'])
            ->whereIn('status', ['Aktif', 'Disetujui HSSE', 'Menunggu Penutupan'])
            ->whereDate('start_date', '<=', $dateTo)
            ->whereDate('end_date', '>=', $dateFrom)
            ->when($areaId, fn ($q) => $q->where('area_id', $areaId))
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->get();

        // Deduplicate workers across overlapping permits in the same period (PRD Section 7.2)
        $uniqueWorkers = collect();
        foreach ($permits as $permit) {
            foreach ($permit->workers as $worker) {
                if (! $uniqueWorkers->has($worker->id)) {
                    $uniqueWorkers->put($worker->id, [
                        'worker' => $worker,
                        'permits' => collect([$permit]),
                    ]);
                } else {
                    $entry = $uniqueWorkers->get($worker->id);
                    $entry['permits']->push($permit);
                }
            }
        }

        $byCompany = $uniqueWorkers->groupBy(fn ($item) => $item['worker']->company->name ?? 'Lainnya')
            ->map(fn ($group) => $group->count());

        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();

        return view('manpower.index', compact(
            'uniqueWorkers', 'byCompany', 'permits', 'areas', 'companies',
            'dateFrom', 'dateTo', 'areaId', 'companyId'
        ));
    }
}
