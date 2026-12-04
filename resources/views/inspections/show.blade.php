@extends('layouts.app')
@section('title', $inspection->inspection_number)
@section('page_title', 'Detail Inspeksi: ' . $inspection->inspection_number)

@section('content')
<div class="card mb-3">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">{{ $inspection->inspectionType->name }} ({{ $inspection->template->document_number }})</h5>
            <div class="small text-muted">
                Tanggal: {{ $inspection->inspection_date->format('d/m/Y') }} | Aset: {{ $inspection->asset->name ?? '-' }} |
                Operator: {{ $inspection->operator_name ?? '-' }} (SIO: {{ $inspection->sio_number ?? '-' }})
            </div>
        </div>
        <span class="badge fs-6 bg-{{ $inspection->overall_result === 'Layak' ? 'success' : ($inspection->overall_result === 'Tidak Layak' ? 'danger' : 'warning text-dark') }}">{{ $inspection->overall_result }}</span>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold">Hasil Checklist</div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered mb-0 small">
            <thead class="table-light"><tr><th>Kode</th><th>Item</th><th>Hasil</th><th>Catatan</th></tr></thead>
            <tbody>
                @foreach($inspection->results as $res)
                <tr>
                    <td>{{ $res->templateItem->item_code ?? '-' }}</td>
                    <td>{{ $res->templateItem->item_description ?? '-' }}</td>
                    <td><span class="badge bg-{{ in_array($res->result, ['Sesuai','Y','Yes']) ? 'success' : 'danger' }}">{{ $res->result }}</span></td>
                    <td>{{ $res->notes }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($inspection->findings->count())
<div class="card">
    <div class="card-header bg-white fw-semibold">Temuan & Corrective Action Terkait</div>
    <div class="card-body">
        @foreach($inspection->findings as $f)
            <div class="mb-2">
                <a href="{{ route('findings.show', $f) }}" class="fw-semibold">{{ $f->finding_number }} - {{ $f->title }}</a>
                <span class="badge bg-warning text-dark">{{ $f->priority }}</span>
                <span class="badge bg-info">{{ $f->status }}</span>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
