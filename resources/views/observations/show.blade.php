@extends('layouts.app')
@section('title', $observation->tracking_code)
@section('page_title', 'Detail Safety Observation: ' . $observation->tracking_code)

@section('content')
<div class="row g-3">
    <div class="col-md-7">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-bold mb-0">{{ $observation->category }}</h5>
                    <span class="badge bg-info">{{ $observation->status }}</span>
                </div>
                <p class="small text-muted">Pelapor: {{ $observation->reporter_name }} | Lokasi: {{ $observation->location_text }} | Waktu: {{ $observation->created_at->format('d/m/Y H:i') }}</p>
                <p>{{ $observation->description }}</p>
                @foreach($observation->attachments as $att)
                    <img src="{{ asset('storage/' . $att->file_path) }}" alt="Foto Temuan" class="img-fluid rounded border" style="max-height: 280px;">
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-5">
        @can('observation.review')
        <div class="card">
            <div class="card-header bg-white fw-semibold">Review & Tindak Lanjut HSSE</div>
            <div class="card-body">
                <form method="POST" action="{{ route('observations.review', $observation) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Status Laporan</label>
                        <select name="status" class="form-select form-select-sm" required>
                            @foreach(['Ditinjau','Ditindaklanjuti','Selesai','Tidak Valid'] as $st)
                                <option value="{{ $st }}" @selected($observation->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Catatan Review</label>
                        <textarea name="review_notes" class="form-control form-control-sm" rows="2" required>{{ $observation->review_notes }}</textarea>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="create_finding" value="1" id="obsFinding" onchange="document.getElementById('obsCaBox').classList.toggle('d-none', !this.checked)">
                        <label class="form-check-label small fw-semibold" for="obsFinding">Buat Temuan & Corrective Action</label>
                    </div>
                    <div id="obsCaBox" class="d-none border rounded p-2 mb-3 bg-light">
                        <div class="mb-2">
                            <label class="form-label small">Prioritas</label>
                            <select name="finding_priority" class="form-select form-select-sm">
                                <option value="Low">Low</option><option value="Medium" selected>Medium</option><option value="High">High</option><option value="Critical">Critical</option>
                            </select>
                        </div>
                        <div class="mb-2"><label class="form-label small">Tindakan Perbaikan</label><textarea name="ca_description" class="form-control form-control-sm" rows="2"></textarea></div>
                        <div class="mb-2">
                            <label class="form-label small">PIC</label>
                            <select name="ca_pic_user_id" class="form-select form-select-sm">
                                @foreach($pics as $pic)<option value="{{ $pic->id }}">{{ $pic->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="mb-2"><label class="form-label small">Tenggat</label><input type="date" name="ca_due_date" value="{{ now()->addDays(5)->toDateString() }}" class="form-control form-control-sm"></div>
                    </div>
                    <button class="btn btn-primary btn-sm w-100">Simpan Review</button>
                </form>
            </div>
        </div>
        @endcan
    </div>
</div>
@endsection
