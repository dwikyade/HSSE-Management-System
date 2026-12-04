@extends('layouts.app')
@section('title', 'HIRA Management')
@section('page_title', 'HIRA (Hazard Identification & Risk Assessment)')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari nomor / judul..." aria-label="Cari HIRA">
            <select name="status" class="form-select w-auto" aria-label="Filter status HIRA">
                <option value="">Semua Status</option>
                @foreach(['Draft','Diajukan','Perlu Revisi','Disetujui','Ditolak'] as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Terapkan Filter</button>
        </form>
        @can('hira.create')
        <a href="{{ route('hiras.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Buat Dokumen HIRA
        </a>
        @endcan
    </div>

    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>No. Dokumen</th><th>Judul</th><th>Area &amp; Perusahaan</th><th>Versi</th><th>Status</th><th>Pembuat</th></tr></thead>
        <tbody>
            @forelse($hiras as $h)
            <tr class="hsse-row-clickable" data-href="{{ route('hiras.show', $h) }}">
                <td data-label="No. Dokumen"><a href="{{ route('hiras.show', $h) }}" class="font-mono fw-semibold text-decoration-none">{{ $h->document_number }}</a></td>
                <td data-label="Judul">{{ $h->title }}</td>
                <td data-label="Area & Perusahaan">{{ $h->area->name ?? '-' }} <div class="small text-muted">{{ $h->company->name ?? '-' }}</div></td>
                <td data-label="Versi" class="font-mono">v{{ $h->version }}</td>
                <td data-label="Status"><x-status-badge :status="$h->status" /></td>
                <td data-label="Pembuat">{{ $h->creator->name }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-0"><x-empty-state icon="bi-exclamation-triangle" title="Belum ada dokumen HIRA" description="Buat analisis bahaya dan penilaian risiko (HIRA) untuk pekerjaan." :actionUrl="auth()->user()->can('hira.create') ? route('hiras.create') : null" actionLabel="Buat HIRA" /></td></tr>
            @endforelse
        </tbody>
    </table>
    @if($hiras->hasPages())<div class="hsse-card-body border-top">{{ $hiras->links() }}</div>@endif
</div>
@endsection
