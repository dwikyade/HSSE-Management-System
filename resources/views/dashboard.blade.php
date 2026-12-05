@extends('layouts.app')
@section('title', 'Dashboard - HSSE Management System')
@section('page_title', 'Dashboard Operasional HSSE')

@section('content')
@php
    $totalUrgent = $urgentObservations->count() + $overdueCas->count() + $actionPermits->count();
    $periodLabel = \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') . ' – ' . \Carbon\Carbon::parse($dateTo)->format('d/m/Y');
@endphp

{{-- 1. PRIORITAS UTAMA: APA YANG BUTUH TINDAKAN SEKARANG --}}
<section class="mb-4" aria-labelledby="urgentHeading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 id="urgentHeading" class="h5 fw-bold mb-0">Butuh Tindakan Sekarang</h2>
            <p class="small text-muted mb-0">Laporan terbuka, tindakan korektif mendekati/lewat tenggat, dan izin kerja yang perlu keputusan atau segera kedaluwarsa.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('permit.create')
            <a href="{{ route('permits.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Ajukan Izin Kerja
            </a>
            @endcan
            @can('inspection.create')
            <a href="{{ route('inspections.create') }}" class="btn btn-outline-secondary">
                <i class="bi bi-clipboard2-check" aria-hidden="true"></i> Mulai Inspeksi
            </a>
            @endcan
        </div>
    </div>

    <div class="row g-3">
        {{-- Observasi Baru --}}
        @can('observation.view')
        <div class="col-lg-4">
            <div class="hsse-card h-100">
                <div class="hsse-card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted">Observasi Baru ({{ $observationsNewCount }})</span>
                    <a href="{{ route('observations.index', ['status' => 'Baru']) }}" class="small text-decoration-none fw-semibold">Lihat semua</a>
                </div>
                <div>
                    @forelse($urgentObservations as $obs)
                        <a href="{{ route('observations.show', $obs) }}" class="hsse-action-item">
                            <div>
                                <div class="fw-semibold small">{{ $obs->location_text }}</div>
                                <div class="small text-muted font-mono">{{ $obs->tracking_code }} · {{ $obs->created_at->diffForHumans() }}</div>
                            </div>
                            <x-status-badge :status="$obs->category" />
                        </a>
                    @empty
                        <div class="p-4 text-center small text-muted">
                            <i class="bi bi-check-circle text-success me-1" aria-hidden="true"></i> Tidak ada laporan observasi baru menunggu review.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endcan

        {{-- Corrective Actions Lewat / Mendekati Tenggat --}}
        @can('finding.view')
        <div class="col-lg-4">
            <div class="hsse-card h-100">
                <div class="hsse-card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted">Tindakan Korektif Terlambat / Segera ({{ $overdueCaCount }} terlambat)</span>
                    <a href="{{ route('findings.index') }}" class="small text-decoration-none fw-semibold">Lihat semua</a>
                </div>
                <div>
                    @forelse($overdueCas as $ca)
                        @php
                            $late = $ca->due_date->isPast() ? $ca->due_date->diffInDays(now()->startOfDay()) : 0;
                        @endphp
                        <a href="{{ route('findings.show', $ca->finding) }}" class="hsse-action-item">
                            <div>
                                <div class="fw-semibold small">{{ Str::limit($ca->finding->title ?? $ca->action_description, 42) }}</div>
                                <div class="small text-muted">PIC: {{ $ca->pic->name ?? '-' }} · Tenggat {{ $ca->due_date->format('d/m/Y') }}</div>
                            </div>
                            @if($late > 0)
                                <span class="hsse-badge hsse-badge-danger"><i class="bi bi-clock-history" aria-hidden="true"></i> Terlambat {{ $late }}h</span>
                            @else
                                <x-status-badge :status="$ca->status" />
                            @endif
                        </a>
                    @empty
                        <div class="p-4 text-center small text-muted">
                            <i class="bi bi-check-circle text-success me-1" aria-hidden="true"></i> Tidak ada tindakan korektif yang melewati tenggat.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endcan

        {{-- Permit Perlu Review / Segera Kedaluwarsa / Suspend --}}
        @can('permit.view')
        <div class="col-lg-4">
            <div class="hsse-card h-100">
                <div class="hsse-card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted">Izin Kerja Perlu Perhatian ({{ $pendingReviewPermits }} antrean)</span>
                    <a href="{{ route('permits.index') }}" class="small text-decoration-none fw-semibold">Lihat semua</a>
                </div>
                <div>
                    @forelse($actionPermits as $ap)
                        <a href="{{ route('permits.show', $ap) }}" class="hsse-action-item">
                            <div>
                                <div class="fw-semibold small">{{ Str::limit($ap->work_title, 38) }}</div>
                                <div class="small text-muted font-mono">{{ $ap->permit_number }} · s/d {{ $ap->end_date->format('d/m/Y') }}</div>
                            </div>
                            <x-status-badge :status="$ap->status" />
                        </a>
                    @empty
                        <div class="p-4 text-center small text-muted">
                            <i class="bi bi-check-circle text-success me-1" aria-hidden="true"></i> Tidak ada izin kerja yang tertunda atau segera habis.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endcan
    </div>
</section>

{{-- Filter Periode & Area --}}
<div class="hsse-card mb-4">
    <div class="hsse-card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label" for="dateFrom">Dari Tanggal</label>
                <input type="date" id="dateFrom" name="date_from" value="{{ $dateFrom }}" class="form-control">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="dateTo">Sampai Tanggal</label>
                <input type="date" id="dateTo" name="date_to" value="{{ $dateTo }}" class="form-control">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" for="areaFilter">Area</label>
                <select id="areaFilter" name="area_id" class="form-select">
                    <option value="">Semua Area</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" @selected($areaId == $area->id)>{{ $area->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" for="compFilter">Perusahaan</label>
                <select id="compFilter" name="company_id" class="form-select">
                    <option value="">Semua Perusahaan</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" @selected($companyId == $company->id)>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-outline-secondary w-100">Terapkan Filter</button>
            </div>
        </form>
    </div>
</div>

{{-- 2. ANGKA RINGKASAN DENGAN LABEL & PERIODE JELAS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="hsse-card h-100">
            <div class="hsse-card-body">
                <div class="small text-muted fw-semibold">Izin Kerja Aktif (Saat ini)</div>
                <div class="kpi-value tabular-nums my-1 text-dark">{{ $activePermitsCount }}</div>
                <div class="small text-muted">Menunggu review: {{ $pendingReviewPermits }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="hsse-card h-100">
            <div class="hsse-card-body">
                <div class="small text-muted fw-semibold">Temuan Belum Ditutup</div>
                <div class="kpi-value tabular-nums my-1 text-dark">{{ $openFindingsCount }}</div>
                <div class="small {{ $overdueCaCount > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">Melewati tenggat: {{ $overdueCaCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="hsse-card h-100">
            <div class="hsse-card-body">
                <div class="small text-muted fw-semibold">Inspeksi ({{ $periodLabel }})</div>
                <div class="kpi-value tabular-nums my-1 text-dark">{{ $inspectionsCount }}</div>
                <div class="small text-muted">Safety Activity: {{ $activitiesCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="hsse-card h-100">
            <div class="hsse-card-body">
                <div class="small text-muted fw-semibold">APD Stok Minimum (Saat ini)</div>
                <div class="kpi-value tabular-nums my-1 text-dark">{{ $lowStockPpeCount }}</div>
                <div class="small text-muted">Permintaan APD pending: {{ $pendingPpeRequests }}</div>
            </div>
        </div>
    </div>
</div>

{{-- 3. GRAFIK YANG MENJAWAB PERTANYAAN NYATA --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-semibold d-flex justify-content-between">
                <span>Status Tindakan Korektif (Keseluruhan)</span>
                <span class="small text-muted">Total: {{ array_sum($caStats) }}</span>
            </div>
            <div class="hsse-card-body">
                @if(count($caStats) > 0)
                    <div style="position: relative; height: 220px;">
                        <canvas id="caChart" aria-label="Grafik Status Tindakan Korektif" role="img"></canvas>
                    </div>
                @else
                    <div class="text-center text-muted small py-5">Belum ada data tindakan korektif.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-semibold d-flex justify-content-between">
                <span>Kepatuhan Hasil Inspeksi ({{ $periodLabel }})</span>
                <span class="small text-muted">Total: {{ array_sum($inspectionStats) }}</span>
            </div>
            <div class="hsse-card-body">
                @if(count($inspectionStats) > 0)
                    <div style="position: relative; height: 220px;">
                        <canvas id="inspectionChart" aria-label="Grafik Kepatuhan Hasil Inspeksi" role="img"></canvas>
                    </div>
                @else
                    <div class="text-center text-muted small py-5">Belum ada data inspeksi pada periode ini.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- 4. RENCANA KERJA HARI INI & PERMIT TERBARU --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-semibold d-flex justify-content-between align-items-center">
                <span>Izin Kerja Periode {{ $periodLabel }}</span>
                @can('permit.view')
                <a href="{{ route('permits.index') }}" class="small text-decoration-none fw-semibold">Lihat Semua</a>
                @endcan
            </div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead>
                    <tr>
                        <th>No. Permit</th>
                        <th>Pekerjaan</th>
                        <th>Area</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPermits as $permit)
                    <tr @can('permit.view') class="hsse-row-clickable" data-href="{{ route('permits.show', $permit) }}" @endcan>
                        <td data-label="No. Permit">
                            @can('permit.view')
                                <a href="{{ route('permits.show', $permit) }}" class="font-mono fw-semibold text-decoration-none">{{ $permit->permit_number }}</a>
                            @else
                                <span class="font-mono fw-semibold text-muted">{{ $permit->permit_number }}</span>
                            @endcan
                        </td>
                        <td data-label="Pekerjaan">{{ Str::limit($permit->work_title, 36) }}</td>
                        <td data-label="Area">{{ $permit->area->name ?? '-' }}</td>
                        <td data-label="Status"><x-status-badge :status="$permit->status" /></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data permit pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-semibold d-flex justify-content-between align-items-center">
                <span>Rencana Kerja Hari Ini ({{ now()->format('d/m/Y') }})</span>
                @can('daily_work_plan.view')
                <a href="{{ route('daily-work-plans.index') }}" class="small text-decoration-none fw-semibold">Kelola DWP</a>
                @endcan
            </div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Area</th><th>Pekerjaan</th><th>Pekerja</th><th>Status</th></tr></thead>
                <tbody>
                    @php $dwpItemCount = 0; @endphp
                    @foreach($todayWorkPlans as $plan)
                        @foreach($plan->items as $item)
                        @php $dwpItemCount++; @endphp
                        <tr>
                            <td data-label="Area" class="fw-medium">{{ $plan->area->name ?? '-' }}</td>
                            <td data-label="Pekerjaan">{{ Str::limit($item->job_title, 28) }}</td>
                            <td data-label="Pekerja" class="tabular-nums">{{ $item->planned_workers_count }} org</td>
                            <td data-label="Status"><x-status-badge :status="$item->status" /></td>
                        </tr>
                        @endforeach
                    @endforeach
                    @if($dwpItemCount === 0)
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada rencana kerja terjadwal hari ini.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') return;

    const caData = @json($caStats);
    const caCanvas = document.getElementById('caChart');
    if (caCanvas && Object.keys(caData).length > 0) {
        const caLabelMap = {
            'Assigned': 'Ditugaskan',
            'In Progress': 'Dikerjakan',
            'Submitted for Verification': 'Verifikasi',
            'Rework': 'Perbaikan Ulang',
            'Closed': 'Selesai',
            'Open': 'Terbuka',
        };
        const caColorMap = {
            'Assigned': '#1D4ED8',
            'In Progress': '#2563EB',
            'Submitted for Verification': '#D97706',
            'Rework': '#DC2626',
            'Closed': '#15803D',
            'Open': '#64748B',
        };
        const keys = Object.keys(caData);
        new Chart(caCanvas, {
            type: 'bar',
            data: {
                labels: keys.map(k => caLabelMap[k] || k),
                datasets: [{
                    label: 'Jumlah Tindakan',
                    data: Object.values(caData),
                    backgroundColor: keys.map(k => caColorMap[k] || '#1D4ED8'),
                    borderRadius: 4,
                    maxBarThickness: 42,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, suggestedMax: 4, ticks: { stepSize: 1, precision: 0 } }
                }
            }
        });
    }

    const inspData = @json($inspectionStats);
    const inspCanvas = document.getElementById('inspectionChart');
    if (inspCanvas && Object.keys(inspData).length > 0) {
        const inspKeys = Object.keys(inspData);
        new Chart(inspCanvas, {
            type: 'bar',
            data: {
                labels: inspKeys.map(k => k === 'Layak dengan Catatan' ? 'Layak (Catatan)' : k),
                datasets: [{
                    label: 'Jumlah Inspeksi',
                    data: Object.values(inspData),
                    backgroundColor: inspKeys.map(k => k === 'Layak' ? '#15803D' : (k === 'Tidak Layak' ? '#DC2626' : '#D97706')),
                    borderRadius: 4,
                    maxBarThickness: 48,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, suggestedMax: 4, ticks: { stepSize: 1, precision: 0 } }
                }
            }
        });
    }
});
</script>
@endpush
