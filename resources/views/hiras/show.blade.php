@extends('layouts.app')
@section('title', $hira->document_number)
@section('page_title', 'Detail HIRA')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'HIRA', 'url' => route('hiras.index')], ['label' => $hira->document_number]]" />
@endsection

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <div class="font-mono text-muted small mb-1">{{ $hira->document_number }} · Versi v{{ $hira->version }}</div>
            <h2 class="h5 fw-bold mb-2">{{ $hira->title }}</h2>
            <x-status-badge :status="$hira->status" />
            <div class="small text-muted mt-2">Area: {{ $hira->area->name ?? '-' }} | Perusahaan: {{ $hira->company->name ?? '-' }}</div>
        </div>
        <div class="d-flex gap-2">
            @if(in_array($hira->status, ['Draft', 'Perlu Revisi']))
            <form method="POST" action="{{ route('hiras.submit', $hira) }}">@csrf<button type="submit" class="btn btn-primary">Ajukan ke HSSE</button></form>
            @endif
        </div>
    </div>
</div>

<div class="hsse-card mb-4">
    <div class="hsse-card-header fw-bold">Matriks Analisis Bahaya &amp; Risiko</div>
    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>#</th><th>Aktivitas</th><th>Bahaya &amp; Dampak</th><th>Risiko Awal</th><th>Pengendalian</th><th>Risiko Residual</th></tr></thead>
        <tbody>
            @forelse($hira->items as $item)
            <tr>
                <td data-label="#">{{ $item->sort_order }}</td>
                <td data-label="Aktivitas" class="fw-semibold">{{ $item->activity }}</td>
                <td data-label="Bahaya & Dampak"><div>{{ $item->hazard }}</div><small class="text-muted">Dampak: {{ $item->impact }}</small></td>
                <td data-label="Risiko Awal" class="tabular-nums">{{ $item->initial_likelihood }}×{{ $item->initial_severity }} = <strong>{{ $item->initial_risk_score }}</strong> <div class="mt-1"><x-status-badge :status="$item->initial_risk_level" /></div></td>
                <td data-label="Pengendalian">@foreach($item->controls as $c)<div><span class="hsse-badge hsse-badge-info">{{ strtoupper($c->control_type) }}</span> {{ $c->description }}</div>@endforeach</td>
                <td data-label="Risiko Residual" class="tabular-nums">{{ $item->residual_likelihood }}×{{ $item->residual_severity }} = <strong>{{ $item->residual_risk_score }}</strong> <div class="mt-1"><x-status-badge :status="$item->residual_risk_level" /></div></td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-0"><x-empty-state icon="bi-exclamation-triangle" title="Belum ada baris risiko" description="Identifikasi bahaya, penilaian risiko awal, dan risiko residual akan tampil di sini." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@can('hira.review')
@if(in_array($hira->status, ['Diajukan', 'Dalam Review HSSE']))
<div class="hsse-card">
    <div class="hsse-card-header fw-bold">Review &amp; Keputusan HSSE</div>
    <div class="hsse-card-body">
        <form method="POST" action="{{ route('hiras.review', $hira) }}" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label class="form-label">Keputusan</label>
                <select name="decision" class="form-select" required>
                    <option value="approved">Setujui Dokumen HIRA</option><option value="revision">Minta Revisi</option><option value="rejected">Tolak Dokumen</option>
                </select>
            </div>
            <div class="col-md-7"><label class="form-label">Catatan Review</label><input type="text" name="comments" class="form-control" placeholder="Catatan review..."></div>
            <div class="col-md-2 d-flex align-items-end"><button type="submit" class="btn btn-primary w-100">Proses Keputusan</button></div>
        </form>
    </div>
</div>
@endif
@endcan
@endsection
