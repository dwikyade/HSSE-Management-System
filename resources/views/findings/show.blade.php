@extends('layouts.app')
@section('title', $finding->finding_number)
@section('page_title', 'Detail Temuan: ' . $finding->finding_number)

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h5 class="fw-bold">{{ $finding->title }}</h5>
            <div>
                <span class="badge bg-warning text-dark">{{ $finding->priority }}</span>
                <span class="badge bg-{{ $finding->status === 'Closed' ? 'success' : 'info' }}">{{ $finding->status }}</span>
            </div>
        </div>
        <p class="small text-muted mb-2">Sumber: {{ $finding->source_type }} | Area: {{ $finding->area->name ?? '-' }}</p>
        <p class="mb-0">{{ $finding->description }}</p>
    </div>
</div>

@foreach($finding->correctiveActions as $ca)
<div class="card mb-3">
    <div class="card-header bg-white fw-semibold d-flex justify-content-between">
        <span>Corrective Action: {{ $ca->action_number }}</span>
        <span class="badge bg-secondary">{{ $ca->status }}</span>
    </div>
    <div class="card-body">
        <p class="mb-2"><strong>Tindakan:</strong> {{ $ca->action_description }}</p>
        <p class="small text-muted">PIC: <strong>{{ $ca->pic->name }}</strong> | Tenggat: <strong>{{ $ca->due_date->format('d/m/Y') }}</strong></p>

        @if($ca->status !== 'Closed')
            @can('finding.update_progress')
            <form method="POST" action="{{ route('corrective-actions.progress', $ca) }}" enctype="multipart/form-data" class="border rounded p-3 mb-3 bg-light">
                @csrf
                <h6 class="small fw-bold">Update Progres PIC</h6>
                <div class="row g-2">
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="In Progress">In Progress</option>
                            <option value="Submitted for Verification">Ajukan Verifikasi (Selesai)</option>
                        </select>
                    </div>
                    <div class="col-md-5"><input type="text" name="completion_notes" class="form-control form-control-sm" placeholder="Catatan penyelesaian..." required></div>
                    <div class="col-md-2"><input type="file" name="evidence" class="form-control form-control-sm"></div>
                    <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Update</button></div>
                </div>
            </form>
            @endcan

            @can('finding.verify')
            @if($ca->status === 'Submitted for Verification')
            <form method="POST" action="{{ route('corrective-actions.verify', $ca) }}" class="border rounded p-3 mb-3 border-success">
                @csrf
                <h6 class="small fw-bold text-success">Verifikasi HSSE</h6>
                <div class="row g-2">
                    <div class="col-md-3">
                        <select name="decision" class="form-select form-select-sm">
                            <option value="Closed">Setujui & Tutup (Closed)</option>
                            <option value="Rework">Kembalikan (Rework)</option>
                        </select>
                    </div>
                    <div class="col-md-7"><input type="text" name="verification_notes" class="form-control form-control-sm" placeholder="Catatan verifikasi..." required></div>
                    <div class="col-md-2"><button class="btn btn-success btn-sm w-100">Verifikasi</button></div>
                </div>
            </form>
            @endif
            @endcan
        @endif

        <div class="small fw-semibold mb-1">Riwayat Progres:</div>
        <ul class="list-group list-group-flush small">
            @foreach($ca->updates as $upd)
            <li class="list-group-item px-0">
                <strong>{{ $upd->user->name }}</strong> ({{ $upd->created_at->format('d/m/Y H:i') }}):
                <span class="badge bg-light text-dark border">{{ $upd->status_from }} → {{ $upd->status_to }}</span>
                — {{ $upd->notes }}
            </li>
            @endforeach
        </ul>
    </div>
</div>
@endforeach
@endsection
