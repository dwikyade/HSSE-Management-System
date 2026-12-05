@extends('layouts.app')
@section('title', $inspection->inspection_number)
@section('page_title', 'Detail Inspeksi')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'Inspeksi', 'url' => route('inspections.index')], ['label' => $inspection->inspection_number]]" />
@endsection

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
            <div>
                <div class="font-mono text-muted small mb-1">{{ $inspection->inspection_number }} · {{ $inspection->template->document_number }}</div>
                <h2 class="h5 fw-bold mb-2">{{ $inspection->inspectionType->name }}</h2>
                <x-status-badge :status="$inspection->overall_result" />
            </div>
            <a href="{{ route('inspections.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Daftar
            </a>
        </div>
        <div class="row g-3 pt-3 border-top small">
            <div class="col-6 col-md-3"><div class="text-muted">Tanggal</div><div class="fw-semibold tabular-nums">{{ $inspection->inspection_date->format('d/m/Y') }}</div></div>
            <div class="col-6 col-md-3"><div class="text-muted">Aset</div><div class="fw-semibold">{{ $inspection->asset->name ?? '-' }}</div></div>
            <div class="col-6 col-md-3"><div class="text-muted">Operator</div><div class="fw-semibold">{{ $inspection->operator_name ?? '-' }}</div></div>
            <div class="col-6 col-md-3"><div class="text-muted">No. SIO</div><div class="fw-semibold font-mono">{{ $inspection->sio_number ?? '-' }}</div></div>
        </div>
    </div>
</div>

<div class="hsse-card mb-4">
    <div class="hsse-card-header fw-bold">Hasil Checklist Pemeriksaan</div>
    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>Kode</th><th>Item Pemeriksaan</th><th>Hasil</th><th>Catatan</th></tr></thead>
        <tbody>
            @forelse($inspection->results as $res)
            <tr>
                <td data-label="Kode" class="font-mono">{{ $res->templateItem->item_code ?? '-' }}</td>
                <td data-label="Item">{{ $res->templateItem->item_description ?? '-' }}</td>
                <td data-label="Hasil"><x-status-badge :status="in_array($res->result, ['Sesuai','Y','Yes']) ? 'Layak' : ($res->result === 'Tidak Berlaku' ? 'Draft' : 'Tidak Layak')" /> <span class="ms-1 small">({{ $res->result }})</span></td>
                <td data-label="Catatan">{{ $res->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="p-0"><x-empty-state icon="bi-clipboard2-check" title="Belum ada hasil pemeriksaan" description="Butir checklist yang diperiksa akan tampil di sini." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($inspection->findings->count())
<div class="hsse-card">
    <div class="hsse-card-header fw-bold">Temuan &amp; Corrective Action Terkait</div>
    <div class="hsse-card-body">
        @foreach($inspection->findings as $f)
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-2 border-bottom">
                <div>
                    <a href="{{ route('findings.show', $f) }}" class="font-mono fw-semibold text-decoration-none">{{ $f->finding_number }}</a>
                    <span class="ms-2">{{ $f->title }}</span>
                </div>
                <div class="d-flex gap-2">
                    <x-status-badge :status="$f->priority" />
                    <x-status-badge :status="$f->status" />
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
