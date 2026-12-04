@extends('layouts.app')
@section('title', $observation->tracking_code)
@section('page_title', 'Detail Safety Observation')

@section('breadcrumbs')
    <x-breadcrumb :items="[
        ['label' => 'Safety Observation', 'url' => route('observations.index')],
        ['label' => $observation->tracking_code],
    ]" />
@endsection

@section('content')
{{-- Summary Header --}}
<div class="hsse-card mb-4">
    <div class="hsse-card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
            <div>
                <div class="font-mono text-muted small mb-1">{{ $observation->tracking_code }}</div>
                <h2 class="h5 fw-bold mb-2">{{ $observation->location_text }}</h2>
                <div class="d-flex flex-wrap gap-2">
                    <x-status-badge :status="$observation->status" />
                    <x-status-badge :status="$observation->category" />
                </div>
            </div>
            <a href="{{ route('observations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Antrean
            </a>
        </div>

        <div class="row g-3 pt-3 border-top small">
            <div class="col-6 col-md-3">
                <div class="text-muted">Area</div>
                <div class="fw-semibold">{{ $observation->area->name ?? 'Tidak ditentukan' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">Pelapor</div>
                <div class="fw-semibold">{{ $observation->reporter_name }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">Waktu Kejadian</div>
                <div class="fw-semibold">{{ $observation->created_at->format('d/m/Y H:i') }} WIB</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">Peninjau HSSE</div>
                <div class="fw-semibold">{{ $observation->reviewer->name ?? 'Belum ditinjau' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Kronologi, Deskripsi, Foto & Temuan Terkait --}}
    <div class="col-lg-7 d-flex flex-column gap-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-semibold">Deskripsi &amp; Bukti Foto</div>
            <div class="hsse-card-body">
                <p class="mb-3">{{ $observation->description }}</p>
                @if($observation->attachments->count())
                    @foreach($observation->attachments as $att)
                        <div class="border rounded p-2 bg-light d-inline-block">
                            <img src="{{ asset('storage/' . $att->file_path) }}" alt="Foto temuan {{ $observation->tracking_code }}" class="img-fluid rounded" style="max-height: 320px;">
                        </div>
                    @endforeach
                @else
                    <div class="hsse-panel-subtle small text-muted">
                        <i class="bi bi-image me-1" aria-hidden="true"></i> Pelapor tidak melampirkan foto.
                    </div>
                @endif
            </div>
        </div>

        @if($observation->findings->count())
        <div class="hsse-card">
            <div class="hsse-card-header fw-semibold">Temuan &amp; Tindakan Korektif Terkait</div>
            <div class="hsse-card-body">
                @foreach($observation->findings as $f)
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-2 border-bottom">
                        <div>
                            <a href="{{ route('findings.show', $f) }}" class="font-mono fw-semibold text-decoration-none">{{ $f->finding_number }}</a>
                            <div class="small text-muted">{{ $f->title }}</div>
                        </div>
                        <x-status-badge :status="$f->status" />
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Tindakan Lanjutan HSSE --}}
    <div class="col-lg-5">
        @can('observation.review')
        <div class="hsse-card">
            <div class="hsse-card-header fw-semibold">Tindak Lanjut &amp; Review HSSE</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('observations.review', $observation) }}" id="obsReviewForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="obsStatusSelect">Keputusan Status</label>
                        <select name="status" id="obsStatusSelect" class="form-select" required>
                            @foreach(['Ditinjau','Ditindaklanjuti','Selesai','Tidak Valid'] as $st)
                                <option value="{{ $st }}" @selected($observation->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="obsReviewNotes">Catatan Review HSSE <span class="text-danger">*</span></label>
                        <textarea name="review_notes" id="obsReviewNotes" class="form-control @error('review_notes') is-invalid @enderror" rows="3" placeholder="Jelaskan hasil peninjauan atau langkah perbaikan..." required>{{ old('review_notes', $observation->review_notes) }}</textarea>
                        @error('review_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="hsse-panel-subtle mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="create_finding" value="1" id="obsFinding" onchange="document.getElementById('obsCaBox').classList.toggle('d-none', !this.checked)">
                            <label class="form-check-label fw-semibold" for="obsFinding">Buat Temuan &amp; Corrective Action</label>
                        </div>
                        <div id="obsCaBox" class="d-none mt-3 pt-3 border-top d-flex flex-column gap-2">
                            <div>
                                <label class="form-label">Prioritas</label>
                                <select name="finding_priority" class="form-select">
                                    <option value="Low">Low</option>
                                    <option value="Medium" selected>Medium</option>
                                    <option value="High">High</option>
                                    <option value="Critical">Critical</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Tindakan Perbaikan</label>
                                <textarea name="ca_description" class="form-control" rows="2" placeholder="Apa yang harus diperbaiki PIC?"></textarea>
                            </div>
                            <div>
                                <label class="form-label">PIC Pelaksana</label>
                                <select name="ca_pic_user_id" class="form-select">
                                    @foreach($pics as $pic)<option value="{{ $pic->id }}">{{ $pic->name }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Tenggat Penyelesaian</label>
                                <input type="date" name="ca_due_date" value="{{ now()->addDays(5)->toDateString() }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" data-loading-text="Menyimpan review...">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i> Simpan Keputusan Review
                    </button>
                </form>
            </div>
        </div>
        @endcan
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('obsStatusSelect')?.addEventListener('change', function () {
    const form = document.getElementById('obsReviewForm');
    if (this.value === 'Tidak Valid') {
        form.dataset.confirmTitle = 'Tandai Laporan Tidak Valid?';
        form.dataset.confirmMessage = 'Laporan ini akan ditandai Tidak Valid dan ditutup dari antrean tindak lanjut.';
        form.dataset.confirmAction = 'Ya, Tandai Tidak Valid';
        form.dataset.confirmTone = 'danger';
    } else {
        delete form.dataset.confirmMessage;
    }
});
</script>
@endpush
