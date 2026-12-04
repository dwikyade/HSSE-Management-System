@extends('layouts.app')
@section('title', 'Dashboard - HSSE Management System')
@section('page_title', 'Dashboard HSSE')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Ringkasan Operasional HSSE</h5>
        <small class="text-muted">Pantau izin kerja, risiko, temuan lapangan, dan kesiapan APD</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @can('permit.create')
        <a href="{{ route('permits.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Ajukan Permit</a>
        @endcan
        @can('inspection.create')
        <a href="{{ route('inspections.create') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-clipboard2-check"></i> Mulai Inspeksi</a>
        @endcan
        @can('finding.view')
        <a href="{{ route('findings.index') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-wrench-adjustable"></i> Temuan & CA</a>
        @endcan
        @can('ppe.view')
        <a href="{{ route('ppe.index') }}" class="btn btn-outline-info btn-sm"><i class="bi bi-shield-plus"></i> Kelola APD</a>
        @endcan
    </div>
</div>

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Area</label>
                <select name="area_id" class="form-select form-select-sm">
                    <option value="">Semua Area</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" @selected($areaId == $area->id)>{{ $area->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Perusahaan</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">Semua Perusahaan</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" @selected($companyId == $company->id)>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark btn-sm w-100"><i class="bi bi-funnel me-1"></i> Terapkan</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-success h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Permit Aktif</div>
                    <div class="fs-2 fw-bold text-success my-1">{{ $activePermitsCount }}</div>
                    <small class="text-muted">Menunggu Review: <strong>{{ $pendingReviewPermits }}</strong></small>
                </div>
                <div class="icon-box bg-success-subtle text-success"><i class="bi bi-file-earmark-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-danger h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Temuan Terbuka</div>
                    <div class="fs-2 fw-bold text-danger my-1">{{ $openFindingsCount }}</div>
                    <small class="text-danger">CA Terlambat: <strong>{{ $overdueCaCount }}</strong></small>
                </div>
                <div class="icon-box bg-danger-subtle text-danger"><i class="bi bi-wrench-adjustable"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-warning h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Observasi Baru</div>
                    <div class="fs-2 fw-bold text-warning my-1">{{ $observationsNewCount }}</div>
                    <small class="text-muted">Inspeksi: <strong>{{ $inspectionsCount }}</strong> | Aktivitas: <strong>{{ $activitiesCount }}</strong></small>
                </div>
                <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-eye"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-info h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Stok APD Minimum</div>
                    <div class="fs-2 fw-bold text-info my-1">{{ $lowStockPpeCount }}</div>
                    <small class="text-muted">Permintaan Pending: <strong>{{ $pendingPpeRequests }}</strong></small>
                </div>
                <div class="icon-box bg-info-subtle text-info"><i class="bi bi-shield-plus"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-text me-1 text-primary"></i> Pengajuan Permit Terbaru</span>
                @can('permit.view')
                <a href="{{ route('permits.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                @endcan
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>No. Permit</th>
                            <th>Jenis</th>
                            <th>Pekerjaan</th>
                            <th>Area</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPermits as $permit)
                        @php
                            $badge = match($permit->status) {
                                'Aktif' => 'success',
                                'Suspend', 'Ditolak' => 'danger',
                                'Ditutup' => 'secondary',
                                default => 'warning text-dark',
                            };
                        @endphp
                        <tr>
                            <td>
                                @can('permit.view')
                                    <a href="{{ route('permits.show', $permit) }}" class="fw-semibold text-decoration-none">{{ $permit->permit_number }}</a>
                                @else
                                    <span class="fw-semibold text-muted">{{ $permit->permit_number }}</span>
                                @endcan
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $permit->permitType->name ?? '-' }}</span></td>
                            <td>{{ Str::limit($permit->work_title, 35) }}</td>
                            <td>{{ $permit->area->name ?? '-' }}</td>
                            <td><span class="badge bg-{{ $badge }}">{{ $permit->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data permit pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-pie-chart me-1 text-primary"></i> Distribusi Status Permit</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if(count($permitStats) > 0)
                    <canvas id="permitChart" height="220"></canvas>
                @else
                    <div class="text-center text-muted small py-5">Belum ada data statistik permit.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar-check me-1 text-success"></i> Rencana Kerja Hari Ini ({{ now()->format('d/m/Y') }})</span>
        @can('daily_work_plan.view')
        <a href="{{ route('daily-work-plans.index') }}" class="btn btn-sm btn-outline-secondary">Kelola DWP</a>
        @endcan
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead><tr><th>Area</th><th>Pekerjaan</th><th>PIC</th><th>Pekerja</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($todayWorkPlans as $plan)
                    @foreach($plan->items as $item)
                    <tr>
                        <td class="fw-medium">{{ $plan->area->name ?? '-' }}</td>
                        <td>{{ $item->job_title }}</td>
                        <td>{{ $item->pic_name ?? '-' }}</td>
                        <td>{{ $item->planned_workers_count }} org</td>
                        <td><span class="badge bg-{{ $item->status === 'Berlangsung' ? 'success' : 'secondary' }}">{{ $item->status }}</span></td>
                    </tr>
                    @endforeach
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada rencana kerja terjadwal hari ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const permitData = @json($permitStats);
const ctx = document.getElementById('permitChart');
if (ctx && Object.keys(permitData).length > 0) {
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(permitData),
            datasets: [{
                data: Object.values(permitData),
                backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#ef4444', '#64748b', '#8b5cf6']
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } }, cutout: '62%' }
    });
}
</script>
@endpush
