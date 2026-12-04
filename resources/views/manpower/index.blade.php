@extends('layouts.app')
@section('title', 'Manpower Monitoring')
@section('page_title', 'Manpower Monitoring (Pemantauan Tenaga Kerja)')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2"><label class="form-label small mb-1">Dari Tanggal</label><input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><label class="form-label small mb-1">Sampai Tanggal</label><input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm"></div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Area</label>
                <select name="area_id" class="form-select form-select-sm">
                    <option value="">Semua Area</option>
                    @foreach($areas as $a)<option value="{{ $a->id }}" @selected($areaId == $a->id)>{{ $a->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Perusahaan</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">Semua Perusahaan</option>
                    @foreach($companies as $c)<option value="{{ $c->id }}" @selected($companyId == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Filter</button></div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card stat-card border-primary h-100">
            <div class="card-body">
                <div class="text-muted small">Total Tenaga Kerja Aktif (Unik)</div>
                <div class="fs-2 fw-bold text-primary">{{ $uniqueWorkers->count() }}</div>
                <small class="text-muted">Dari {{ $permits->count() }} permit aktif/disetujui</small>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Rekap per Perusahaan / Subkontraktor</div>
            <div class="card-body d-flex flex-wrap gap-3">
                @forelse($byCompany as $compName => $count)
                    <div class="border rounded px-3 py-2 bg-light">
                        <div class="small text-muted">{{ $compName }}</div>
                        <div class="fs-5 fw-bold">{{ $count }} <span class="fs-6 fw-normal">orang</span></div>
                    </div>
                @empty
                    <div class="text-muted small">Tidak ada data tenaga kerja aktif pada periode ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-semibold">Detail Tenaga Kerja Aktif</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Nama Pekerja</th><th>Perusahaan</th><th>Jabatan</th><th>Permit Terkait</th></tr></thead>
            <tbody>
                @forelse($uniqueWorkers as $entry)
                <tr>
                    <td class="fw-semibold">{{ $entry['worker']->name }}</td>
                    <td>{{ $entry['worker']->company->name ?? '-' }}</td>
                    <td>{{ $entry['worker']->position ?? '-' }}</td>
                    <td>
                        @foreach($entry['permits'] as $p)
                            <a href="{{ route('permits.show', $p) }}" class="badge bg-info-subtle text-info text-decoration-none">{{ $p->permit_number }} ({{ $p->area->name ?? '-' }})</a>
                        @endforeach
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada tenaga kerja tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
