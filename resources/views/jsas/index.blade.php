@extends('layouts.app')
@section('title', 'JSA Management')
@section('page_title', 'Job Safety Analysis (JSA)')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari nomor / judul..." aria-label="Cari JSA">
            <select name="status" class="form-select w-auto" aria-label="Filter status JSA">
                <option value="">Semua Status</option>
                @foreach(['Draft','Diajukan','Perlu Revisi','Disetujui','Ditolak'] as $st)<option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>@endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Terapkan Filter</button>
        </form>
        @can('jsa.create')
        <a href="{{ route('jsas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> Buat Dokumen JSA</a>
        @endcan
    </div>

    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>No. Dokumen</th><th>Judul</th><th>Ref. HIRA</th><th>Area</th><th>Status</th><th>Pembuat</th></tr></thead>
        <tbody>
            @forelse($jsas as $j)
            <tr class="hsse-row-clickable" data-href="{{ route('jsas.show', $j) }}">
                <td data-label="No. Dokumen"><a href="{{ route('jsas.show', $j) }}" class="font-mono fw-semibold text-decoration-none">{{ $j->document_number }}</a></td>
                <td data-label="Judul">{{ $j->title }}</td>
                <td data-label="Ref. HIRA" class="font-mono">{{ $j->hira->document_number ?? '-' }}</td>
                <td data-label="Area">{{ $j->area->name ?? '-' }}</td>
                <td data-label="Status"><x-status-badge :status="$j->status" /></td>
                <td data-label="Pembuat">{{ $j->creator->name }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-0"><x-empty-state icon="bi-list-task" title="Belum ada dokumen JSA" description="Susun tahapan pekerjaan, identifikasi bahaya, dan tindakan pengendaliannya." :actionUrl="auth()->user()->can('jsa.create') ? route('jsas.create') : null" actionLabel="Buat JSA" /></td></tr>
            @endforelse
        </tbody>
    </table>
    @if($jsas->hasPages())<div class="hsse-card-body border-top">{{ $jsas->links() }}</div>@endif
</div>
@endsection
