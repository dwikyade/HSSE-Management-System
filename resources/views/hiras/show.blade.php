@extends('layouts.app')
@section('title', $hira->document_number)
@section('page_title', 'Detail HIRA: ' . $hira->document_number)

@section('content')
<div class="card mb-3">
    <div class="card-body d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">{{ $hira->title }}</h5>
            <div class="small text-muted">
                No: <strong>{{ $hira->document_number }}</strong> | Versi: v{{ $hira->version }} |
                Area: {{ $hira->area->name ?? '-' }} | Perusahaan: {{ $hira->company->name ?? '-' }}
            </div>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge fs-6 bg-{{ $hira->status === 'Disetujui' ? 'success' : ($hira->status === 'Ditolak' ? 'danger' : 'warning text-dark') }}">{{ $hira->status }}</span>
            @if(in_array($hira->status, ['Draft', 'Perlu Revisi']))
            <form method="POST" action="{{ route('hiras.submit', $hira) }}">
                @csrf
                <button class="btn btn-sm btn-primary">Ajukan ke HSSE</button>
            </form>
            @endif
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold">Matriks Analisis Bahaya & Risiko</div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Aktivitas</th><th>Bahaya & Dampak</th>
                    <th>Risiko Awal (L×S)</th><th>Pengendalian</th><th>Risiko Residual (L×S)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hira->items as $item)
                <tr>
                    <td>{{ $item->sort_order }}</td>
                    <td class="fw-semibold">{{ $item->activity }}</td>
                    <td><div>{{ $item->hazard }}</div><small class="text-muted">Dampak: {{ $item->impact }}</small></td>
                    <td>{{ $item->initial_likelihood }}×{{ $item->initial_severity }} = <strong>{{ $item->initial_risk_score }}</strong> <span class="badge bg-danger-subtle text-danger">{{ $item->initial_risk_level }}</span></td>
                    <td>
                        @foreach($item->controls as $c)
                            <div><span class="badge bg-info-subtle text-info">{{ strtoupper($c->control_type) }}</span> {{ $c->description }}</div>
                        @endforeach
                    </td>
                    <td>{{ $item->residual_likelihood }}×{{ $item->residual_severity }} = <strong>{{ $item->residual_risk_score }}</strong> <span class="badge bg-success-subtle text-success">{{ $item->residual_risk_level }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@can('hira.review')
@if(in_array($hira->status, ['Diajukan', 'Dalam Review HSSE']))
<div class="card mb-3">
    <div class="card-header bg-white fw-semibold">Review & Keputusan HSSE</div>
    <div class="card-body">
        <form method="POST" action="{{ route('hiras.review', $hira) }}" class="row g-2">
            @csrf
            <div class="col-md-3">
                <select name="decision" class="form-select form-select-sm" required>
                    <option value="approved">Setujui (Approved)</option>
                    <option value="revision">Minta Revisi</option>
                    <option value="rejected">Tolak</option>
                </select>
            </div>
            <div class="col-md-7"><input type="text" name="comments" class="form-control form-control-sm" placeholder="Catatan review..."></div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Simpan Keputusan</button></div>
        </form>
    </div>
</div>
@endif
@endcan
@endsection
