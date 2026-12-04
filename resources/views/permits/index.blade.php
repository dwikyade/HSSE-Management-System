@extends('layouts.app')
@section('title', 'Permit / Izin Kerja')
@section('page_title', 'Permit / Pengajuan Izin Kerja')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="No. Permit / Judul...">
            <select name="permit_type_id" class="form-select form-select-sm">
                <option value="">Semua Jenis</option>
                @foreach($permitTypes as $pt)<option value="{{ $pt->id }}" @selected(request('permit_type_id') == $pt->id)>{{ $pt->name }}</option>@endforeach
            </select>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(['Draft','Diajukan','Perlu Revisi','Menunggu SPV','Aktif','Suspend','Ditutup','Ditolak'] as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
        <div class="d-flex gap-2">
            <a href="{{ route('export.permits') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
            @can('permit.create')
            <a href="{{ route('permits.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Ajukan Permit</a>
            @endcan
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr><th>No. Permit</th><th>Jenis</th><th>Pekerjaan</th><th>Perusahaan</th><th>Area</th><th>Tanggal</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($permits as $p)
                <tr>
                    <td><a href="{{ route('permits.show', $p) }}" class="fw-semibold text-decoration-none">{{ $p->permit_number }}</a></td>
                    <td><span class="badge bg-info-subtle text-info">{{ $p->permitType->name ?? '-' }}</span></td>
                    <td>{{ Str::limit($p->work_title, 40) }}</td>
                    <td>{{ $p->company->name ?? '-' }}</td>
                    <td>{{ $p->area->name ?? '-' }}</td>
                    <td>{{ $p->start_date->format('d/m/Y') }} - {{ $p->end_date->format('d/m/Y') }}</td>
                    <td>
                        @php
                            $badge = match($p->status) {
                                'Aktif' => 'success',
                                'Suspend', 'Ditolak' => 'danger',
                                'Ditutup' => 'secondary',
                                default => 'warning text-dark',
                            };
                        @endphp
                        <span class="badge bg-{{ $badge }}">{{ $p->status }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan permit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $permits->links() }}</div>
</div>
@endsection
