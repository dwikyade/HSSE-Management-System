@extends('layouts.app')
@section('title', $jsa->document_number)
@section('page_title', 'Detail JSA: ' . $jsa->document_number)

@section('content')
<div class="card mb-3">
    <div class="card-body d-flex justify-content-between align-items-start">
        <div>
            <h5 class="fw-bold mb-1">{{ $jsa->title }}</h5>
            <div class="small text-muted">No: <strong>{{ $jsa->document_number }}</strong> | Area: {{ $jsa->area->name ?? '-' }} | HIRA: {{ $jsa->hira->document_number ?? '-' }}</div>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge fs-6 bg-{{ $jsa->status === 'Disetujui' ? 'success' : ($jsa->status === 'Ditolak' ? 'danger' : 'warning text-dark') }}">{{ $jsa->status }}</span>
            @if(in_array($jsa->status, ['Draft', 'Perlu Revisi']))
            <form method="POST" action="{{ route('jsas.submit', $jsa) }}">@csrf<button class="btn btn-sm btn-primary">Ajukan ke HSSE</button></form>
            @endif
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold">Rincian Tahapan Pekerjaan</div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0 small">
            <thead class="table-light"><tr><th>No</th><th>Tahapan Pekerjaan</th><th>Bahaya & Risiko</th><th>Tindakan Pengendalian</th></tr></thead>
            <tbody>
                @foreach($jsa->steps as $step)
                <tr>
                    <td>{{ $step->step_number }}</td>
                    <td class="fw-semibold">{{ $step->step_description }}</td>
                    <td>
                        @foreach($step->hazards as $hz)
                            <div>{{ $hz->hazard_description }} <span class="badge bg-warning text-dark">{{ $hz->risk_level }}</span></div>
                        @endforeach
                    </td>
                    <td>
                        @foreach($step->hazards as $hz)
                            @foreach($hz->controls as $ct)
                                <div>- {{ $ct->control_measure }} <small class="text-muted">({{ $ct->responsible_person ?? '-' }})</small></div>
                            @endforeach
                        @endforeach
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@can('jsa.review')
@if(in_array($jsa->status, ['Diajukan', 'Dalam Review HSSE']))
<div class="card">
    <div class="card-header bg-white fw-semibold">Review & Keputusan HSSE</div>
    <div class="card-body">
        <form method="POST" action="{{ route('jsas.review', $jsa) }}" class="row g-2">
            @csrf
            <div class="col-md-3">
                <select name="decision" class="form-select form-select-sm">
                    <option value="approved">Setujui (Approved)</option>
                    <option value="revision">Minta Revisi</option>
                    <option value="rejected">Tolak</option>
                </select>
            </div>
            <div class="col-md-7"><input type="text" name="comments" class="form-control form-control-sm" placeholder="Catatan review..."></div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Simpan</button></div>
        </form>
    </div>
</div>
@endif
@endcan
@endsection
