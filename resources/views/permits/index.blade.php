@extends('layouts.app')
@section('title', 'Permit / Izin Kerja')
@section('page_title', 'Permit / Pengajuan Izin Kerja')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari No. Permit / Judul..." aria-label="Cari permit">
            <select name="permit_type_id" class="form-select w-auto" aria-label="Filter jenis permit">
                <option value="">Semua Jenis</option>
                @foreach($permitTypes as $pt)
                    <option value="{{ $pt->id }}" @selected(request('permit_type_id') == $pt->id)>{{ $pt->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select w-auto" aria-label="Filter status permit">
                <option value="">Semua Status</option>
                @foreach(['Draft','Diajukan','Perlu Revisi','Menunggu SPV','Aktif','Suspend','Ditutup','Ditolak'] as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Terapkan Filter</button>
        </form>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('export.permits') }}" class="btn btn-outline-secondary">
                <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> Ekspor CSV
            </a>
            @can('permit.create')
            <a href="{{ route('permits.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Ajukan Izin Kerja
            </a>
            @endcan
        </div>
    </div>

    <table class="table hsse-table hsse-table-stack mb-0">
        <thead>
            <tr>
                <th>No. Permit</th>
                <th>Jenis</th>
                <th>Pekerjaan</th>
                <th>Perusahaan &amp; Area</th>
                <th>Masa Berlaku</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($permits as $p)
            <tr class="hsse-row-clickable" data-href="{{ route('permits.show', $p) }}">
                <td data-label="No. Permit">
                    <a href="{{ route('permits.show', $p) }}" class="font-mono fw-semibold text-decoration-none">{{ $p->permit_number }}</a>
                </td>
                <td data-label="Jenis"><span class="hsse-badge hsse-badge-neutral">{{ $p->permitType->name ?? '-' }}</span></td>
                <td data-label="Pekerjaan">{{ Str::limit($p->work_title, 42) }}</td>
                <td data-label="Perusahaan & Area">
                    <div class="fw-medium">{{ $p->company->name ?? '-' }}</div>
                    <div class="small text-muted">{{ $p->area->name ?? '-' }}</div>
                </td>
                <td data-label="Masa Berlaku" class="tabular-nums">{{ $p->start_date->format('d/m/Y') }} – {{ $p->end_date->format('d/m/Y') }}</td>
                <td data-label="Status"><x-status-badge :status="$p->status" /></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-0">
                    <x-empty-state
                        icon="bi-file-earmark-text"
                        title="Belum ada pengajuan izin kerja"
                        description="Ajukan izin kerja umum atau khusus sebelum pekerjaan berisiko dimulai."
                        :actionUrl="auth()->user()->can('permit.create') ? route('permits.create') : null"
                        actionLabel="Ajukan Izin Kerja"
                    />
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($permits->hasPages())
    <div class="hsse-card-body border-top">{{ $permits->links() }}</div>
    @endif
</div>
@endsection
