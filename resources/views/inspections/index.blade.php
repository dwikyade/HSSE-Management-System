@extends('layouts.app')
@section('title', 'Inspeksi Peralatan')
@section('page_title', 'Inspeksi Peralatan & Fasilitas')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2">
            <select name="inspection_type_id" class="form-select form-select-sm">
                <option value="">Semua Jenis</option>
                @foreach($types as $t)<option value="{{ $t->id }}" @selected(request('inspection_type_id') == $t->id)>{{ $t->name }}</option>@endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
        <div class="d-flex gap-2">
            <a href="{{ route('export.inspections') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
            @can('inspection.create')
            <a href="{{ route('inspections.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Mulai Inspeksi</a>
            @endcan
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>No. Inspeksi</th><th>Jenis</th><th>Aset / Objek</th><th>Tanggal</th><th>Pemeriksa</th><th>Hasil</th></tr></thead>
            <tbody>
                @forelse($inspections as $insp)
                <tr>
                    <td><a href="{{ route('inspections.show', $insp) }}" class="fw-semibold text-decoration-none">{{ $insp->inspection_number }}</a></td>
                    <td>{{ $insp->inspectionType->name ?? '-' }}</td>
                    <td>{{ $insp->asset->name ?? '-' }}</td>
                    <td>{{ $insp->inspection_date->format('d/m/Y') }}</td>
                    <td>{{ $insp->inspector->name ?? '-' }}</td>
                    <td><span class="badge bg-{{ $insp->overall_result === 'Layak' ? 'success' : ($insp->overall_result === 'Tidak Layak' ? 'danger' : 'warning text-dark') }}">{{ $insp->overall_result }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data inspeksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $inspections->links() }}</div>
</div>
@endsection
