@extends('layouts.app')
@section('title', $jsa->document_number)
@section('page_title', 'Detail JSA')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'JSA', 'url' => route('jsas.index')], ['label' => $jsa->document_number]]" />
@endsection

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <div class="font-mono text-muted small mb-1">{{ $jsa->document_number }} · Versi v{{ $jsa->version }}</div>
            <h2 class="h5 fw-bold mb-2">{{ $jsa->title }}</h2>
            <x-status-badge :status="$jsa->status" />
            <div class="small text-muted mt-2">Area: {{ $jsa->area->name ?? '-' }} | Ref. HIRA: <span class="font-mono">{{ $jsa->hira->document_number ?? '-' }}</span></div>
        </div>
        @if(in_array($jsa->status, ['Draft', 'Perlu Revisi']))
        <form method="POST" action="{{ route('jsas.submit', $jsa) }}">@csrf<button type="submit" class="btn btn-primary">Ajukan ke HSSE</button></form>
        @endif
    </div>
</div>

<div class="hsse-card mb-4">
    <div class="hsse-card-header fw-bold">Rincian Tahapan Pekerjaan</div>
    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>No</th><th>Tahapan Pekerjaan</th><th>Bahaya &amp; Risiko</th><th>Tindakan Pengendalian</th></tr></thead>
        <tbody>
            @forelse($jsa->steps as $step)
            <tr>
                <td data-label="No" class="tabular-nums">{{ $step->step_number }}</td>
                <td data-label="Tahapan" class="fw-semibold">{{ $step->step_description }}</td>
                <td data-label="Bahaya & Risiko">
                    @foreach($step->hazards as $hz)
                        <div class="mb-1">{{ $hz->hazard_description }} <x-status-badge :status="$hz->risk_level" /></div>
                    @endforeach
                </td>
                <td data-label="Pengendalian">
                    @foreach($step->hazards as $hz)
                        @foreach($hz->controls as $ct)
                            <div>• {{ $ct->control_measure }} <small class="text-muted">({{ $ct->responsible_person ?? '-' }})</small></div>
                        @endforeach
                    @endforeach
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="p-0"><x-empty-state icon="bi-list-task" title="Belum ada tahapan pekerjaan" description="Tahapan, bahaya, dan tindakan pengendalian akan tampil di sini." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@can('jsa.review')
@if(in_array($jsa->status, ['Diajukan', 'Dalam Review HSSE']))
<div class="hsse-card">
    <div class="hsse-card-header fw-bold">Review &amp; Keputusan HSSE</div>
    <div class="hsse-card-body">
        <form method="POST" action="{{ route('jsas.review', $jsa) }}" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label class="form-label">Keputusan</label>
                <select name="decision" class="form-select">
                    <option value="approved">Setujui Dokumen JSA</option><option value="revision">Minta Revisi</option><option value="rejected">Tolak Dokumen</option>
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
