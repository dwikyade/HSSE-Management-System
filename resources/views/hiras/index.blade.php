@extends('layouts.app')
@section('title', 'HIRA Management')
@section('page_title', 'HIRA (Hazard Identification & Risk Assessment)')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nomor / judul...">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(['Draft','Diajukan','Perlu Revisi','Disetujui','Ditolak'] as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
        @can('hira.create')
        <a href="{{ route('hiras.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Buat HIRA</a>
        @endcan
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>No. Dokumen</th><th>Judul</th><th>Area</th><th>Perusahaan</th><th>Versi</th><th>Status</th><th>Pembuat</th></tr></thead>
            <tbody>
                @forelse($hiras as $h)
                <tr>
                    <td><a href="{{ route('hiras.show', $h) }}" class="fw-semibold text-decoration-none">{{ $h->document_number }}</a></td>
                    <td>{{ $h->title }}</td>
                    <td>{{ $h->area->name ?? '-' }}</td>
                    <td>{{ $h->company->name ?? '-' }}</td>
                    <td>v{{ $h->version }}</td>
                    <td><span class="badge bg-{{ $h->status === 'Disetujui' ? 'success' : ($h->status === 'Ditolak' ? 'danger' : 'warning text-dark') }}">{{ $h->status }}</span></td>
                    <td>{{ $h->creator->name }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada dokumen HIRA.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $hiras->links() }}</div>
</div>
@endsection
