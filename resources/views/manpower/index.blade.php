@extends('layouts.app')
@section('title', 'Manpower Monitoring')
@section('page_title', 'Manpower Monitoring (Pemantauan Tenaga Kerja)')

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-2"><label class="form-label">Dari Tanggal</label><input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control"></div>
            <div class="col-6 col-md-2"><label class="form-label">Sampai Tanggal</label><input type="date" name="date_to" value="{{ $dateTo }}" class="form-control"></div>
            <div class="col-6 col-md-3">
                <label class="form-label">Area</label>
                <select name="area_id" class="form-select"><option value="">Semua Area</option>@foreach($areas as $a)<option value="{{ $a->id }}" @selected($areaId == $a->id)>{{ $a->name }}</option>@endforeach</select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label">Perusahaan</label>
                <select name="company_id" class="form-select"><option value="">Semua Perusahaan</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected($companyId == $c->id)>{{ $c->name }}</option>@endforeach</select>
            </div>
            <div class="col-12 col-md-2"><button type="submit" class="btn btn-outline-secondary w-100">Terapkan Filter</button></div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="hsse-card h-100">
            <div class="hsse-card-body">
                <div class="small text-muted fw-semibold">Total Tenaga Kerja Aktif (Unik)</div>
                <div class="kpi-value tabular-nums my-1">{{ $uniqueWorkers->count() }}</div>
                <div class="small text-muted">Dari {{ $permits->count() }} izin kerja aktif/disetujui</div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-bold">Rekap per Perusahaan / Subkontraktor</div>
            <div class="hsse-card-body d-flex flex-wrap gap-3">
                @forelse($byCompany as $compName => $count)
                    <div class="hsse-panel-subtle border">
                        <div class="small text-muted">{{ $compName }}</div>
                        <div class="fs-5 fw-bold tabular-nums">{{ $count }} <span class="fs-6 fw-normal">orang</span></div>
                    </div>
                @empty
                    <div class="text-muted small">Tidak ada data tenaga kerja aktif pada periode ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="hsse-card">
    <div class="hsse-card-header fw-bold">Detail Tenaga Kerja Aktif</div>
    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>Nama Pekerja</th><th>Perusahaan</th><th>Jabatan</th><th>Izin Kerja Terkait</th></tr></thead>
        <tbody>
            @forelse($uniqueWorkers as $entry)
            <tr>
                <td data-label="Nama Pekerja" class="fw-semibold">{{ $entry['worker']->name }}</td>
                <td data-label="Perusahaan">{{ $entry['worker']->company->name ?? '-' }}</td>
                <td data-label="Jabatan">{{ $entry['worker']->position ?? '-' }}</td>
                <td data-label="Izin Kerja">
                    @foreach($entry['permits'] as $p)
                        <a href="{{ route('permits.show', $p) }}" class="hsse-badge hsse-badge-info text-decoration-none font-mono me-1">{{ $p->permit_number }} ({{ $p->area->name ?? '-' }})</a>
                    @endforeach
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="p-0"><x-empty-state icon="bi-people" title="Tidak ada tenaga kerja tercatat" description="Tenaga kerja yang terdaftar pada izin kerja aktif akan tampil di sini." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
