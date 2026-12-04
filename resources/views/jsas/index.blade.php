@extends('layouts.app')
@section('title', 'JSA Management')
@section('page_title', 'Job Safety Analysis (JSA)')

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
        @can('jsa.create')
        <a href="{{ route('jsas.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Buat JSA</a>
        @endcan
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>No. Dokumen</th><th>Judul</th><th>Ref. HIRA</th><th>Area</th><th>Status</th><th>Pembuat</th></tr></thead>
            <tbody>
                @forelse($jsas as $j)
                <tr>
                    <td><a href="{{ route('jsas.show', $j) }}" class="fw-semibold text-decoration-none">{{ $j->document_number }}</a></td>
                    <td>{{ $j->title }}</td>
                    <td>{{ $j->hira->document_number ?? '-' }}</td>
                    <td>{{ $j->area->name ?? '-' }}</td>
                    <td><span class="badge bg-{{ $j->status === 'Disetujui' ? 'success' : ($j->status === 'Ditolak' ? 'danger' : 'warning text-dark') }}">{{ $j->status }}</span></td>
                    <td>{{ $j->creator->name }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada dokumen JSA.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $jsas->links() }}</div>
</div>
@endsection
