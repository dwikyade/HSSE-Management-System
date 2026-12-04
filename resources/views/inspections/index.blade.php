@extends('layouts.app')
@section('title', 'Inspeksi Peralatan')
@section('page_title', 'Inspeksi Peralatan & Fasilitas')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="inspection_type_id" class="form-select w-auto" aria-label="Filter jenis inspeksi">
                <option value="">Semua Jenis Inspeksi</option>
                @foreach($types as $t)<option value="{{ $t->id }}" @selected(request('inspection_type_id') == $t->id)>{{ $t->name }}</option>@endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Terapkan Filter</button>
        </form>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('export.inspections') }}" class="btn btn-outline-secondary">
                <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> Ekspor CSV
            </a>
            @can('inspection.create')
            <a href="{{ route('inspections.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Mulai Inspeksi
            </a>
            @endcan
        </div>
    </div>

    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>No. Inspeksi</th><th>Jenis</th><th>Aset / Objek</th><th>Tanggal</th><th>Pemeriksa</th><th>Hasil</th></tr></thead>
        <tbody>
            @forelse($inspections as $insp)
            <tr class="hsse-row-clickable" data-href="{{ route('inspections.show', $insp) }}">
                <td data-label="No. Inspeksi"><a href="{{ route('inspections.show', $insp) }}" class="font-mono fw-semibold text-decoration-none">{{ $insp->inspection_number }}</a></td>
                <td data-label="Jenis">{{ $insp->inspectionType->name ?? '-' }}</td>
                <td data-label="Aset">{{ $insp->asset->name ?? '-' }}</td>
                <td data-label="Tanggal" class="tabular-nums">{{ $insp->inspection_date->format('d/m/Y') }}</td>
                <td data-label="Pemeriksa">{{ $insp->inspector->name ?? '-' }}</td>
                <td data-label="Hasil"><x-status-badge :status="$insp->overall_result" /></td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-0"><x-empty-state icon="bi-clipboard2-check" title="Belum ada catatan inspeksi" description="Mulai inspeksi berkala atau pra-pakai peralatan." :actionUrl="auth()->user()->can('inspection.create') ? route('inspections.create') : null" actionLabel="Mulai Inspeksi" /></td></tr>
            @endforelse
        </tbody>
    </table>
    @if($inspections->hasPages())<div class="hsse-card-body border-top">{{ $inspections->links() }}</div>@endif
</div>
@endsection
