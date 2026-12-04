@extends('layouts.app')
@section('title', $permit->permit_number)
@section('page_title', 'Detail Izin Kerja')

@section('breadcrumbs')
    <x-breadcrumb :items="[
        ['label' => 'Permit / Izin Kerja', 'url' => route('permits.index')],
        ['label' => $permit->permit_number],
    ]" />
@endsection

@section('content')
{{-- Summary Header --}}
<div class="hsse-card mb-4">
    <div class="hsse-card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
            <div>
                <div class="font-mono text-muted small mb-1">{{ $permit->permit_number }} · {{ $permit->template->document_number ?? '-' }}</div>
                <h2 class="h5 fw-bold mb-2">{{ $permit->work_title }}</h2>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <x-status-badge :status="$permit->status" />
                    <span class="hsse-badge hsse-badge-neutral">{{ $permit->permitType->name }}</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if(in_array($permit->status, ['Draft', 'Perlu Revisi']))
                <form method="POST" action="{{ route('permits.submit', $permit) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send-fill" aria-hidden="true"></i> Ajukan ke HSSE
                    </button>
                </form>
                @endif
                @if($permit->canGeneratePdf())
                <a href="{{ route('permits.pdf', $permit) }}" target="_blank" class="btn btn-outline-secondary">
                    <i class="bi bi-file-pdf" aria-hidden="true"></i> Unduh PDF Resmi
                </a>
                @endif
            </div>
        </div>

        <div class="row g-3 pt-3 border-top small">
            <div class="col-6 col-md-3">
                <div class="text-muted">Perusahaan</div>
                <div class="fw-semibold">{{ $permit->company->name ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">Area &amp; Lokasi</div>
                <div class="fw-semibold">{{ $permit->area->name ?? '-' }} ({{ $permit->exact_location ?? '-' }})</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">PIC Vendor</div>
                <div class="fw-semibold">{{ $permit->vendor_pic_name }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">Masa Berlaku</div>
                <div class="fw-semibold tabular-nums">{{ $permit->start_date->format('d/m/Y') }} – {{ $permit->end_date->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Workflow Stepper --}}
@php
    $steps = ['Draft', 'Diajukan', 'Menunggu SPV', 'Aktif', 'Ditutup'];
    $statusMap = [
        'Draft' => 0, 'Perlu Revisi' => 1, 'Diajukan' => 1, 'Dalam Review HSSE' => 1,
        'Disetujui HSSE' => 2, 'Menunggu SPV' => 2, 'Aktif' => 3, 'Suspend' => 3,
        'Menunggu Penutupan' => 3, 'Ditutup' => 4, 'Ditolak' => 1,
    ];
    $currentStep = $statusMap[$permit->status] ?? 0;
@endphp
<div class="hsse-card mb-4">
    <div class="hsse-card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            @foreach($steps as $idx => $stepLabel)
                <div class="d-flex align-items-center gap-2 {{ $idx <= $currentStep ? 'text-primary fw-semibold' : 'text-muted' }}">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center {{ $idx < $currentStep ? 'bg-success text-white' : ($idx === $currentStep ? 'bg-primary text-white' : 'bg-light border text-muted') }}" style="width: 28px; height: 28px; font-size: 12px;">
                        @if($idx < $currentStep)<i class="bi bi-check-lg" aria-hidden="true"></i>@else{{ $idx + 1 }}@endif
                    </span>
                    <span class="small">{{ $stepLabel }}</span>
                </div>
                @if(!$loop->last)
                    <div class="flex-grow-1 border-top d-none d-md-block mx-2 {{ $idx < $currentStep ? 'border-success' : '' }}"></div>
                @endif
            @endforeach
        </div>
        @if(in_array($permit->status, ['Perlu Revisi', 'Suspend', 'Ditolak']))
            <div class="hsse-alert {{ $permit->status === 'Perlu Revisi' ? 'hsse-alert-warning' : 'hsse-alert-danger' }} mt-3">
                <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
                <div>
                    <strong>Status Khusus ({{ $permit->status }}):</strong>
                    @if($permit->status === 'Suspend')
                        Pekerjaan dihentikan sementara. Lakukan evaluasi HSSE dan pengukuran gas ulang sebelum mengaktifkan kembali.
                    @elseif($permit->status === 'Perlu Revisi')
                        {{ $permit->revisions->first()?->notes ?? 'Silakan perbaiki pengajuan dan ajukan ulang.' }}
                    @else
                        Pengajuan izin kerja ditolak.
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Detail Pekerjaan & Sumber Daya --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-bold">Detail Pekerjaan &amp; Dokumen Risiko</div>
            <div class="hsse-card-body small">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="160" class="text-muted">Deskripsi</th><td>{{ $permit->work_description }}</td></tr>
                    <tr><th class="text-muted">JSA Terkait</th><td>@if($permit->jsa)<a href="{{ route('jsas.show', $permit->jsa) }}" class="font-mono">{{ $permit->jsa->document_number }}</a>@else - @endif</td></tr>
                    <tr><th class="text-muted">HIRA Terkait</th><td>@if($permit->hira)<a href="{{ route('hiras.show', $permit->hira) }}" class="font-mono">{{ $permit->hira->document_number }}</a>@else - @endif</td></tr>
                    @if($permit->parentPermit)
                    <tr><th class="text-muted">Permit Induk</th><td><a href="{{ route('permits.show', $permit->parentPermit) }}" class="font-mono">{{ $permit->parentPermit->permit_number }}</a></td></tr>
                    @endif
                    @if($permit->relatedSpecialPermits->count())
                    <tr><th class="text-muted">Permit Khusus</th><td>
                        @foreach($permit->relatedSpecialPermits as $sp)
                            <a href="{{ route('permits.show', $sp) }}" class="text-decoration-none me-1"><x-status-badge :status="$sp->status" /> {{ $sp->permit_number }}</a>
                        @endforeach
                    </td></tr>
                    @endif
                    <tr><th class="text-muted">APD &amp; Fasilitas</th><td>{{ implode(', ', $permit->ppe_facilities ?? []) ?: '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-bold">Tenaga Kerja ({{ $permit->workers->count() }}) &amp; Peralatan</div>
            <div class="hsse-card-body small">
                <div class="fw-semibold mb-2">Daftar Pekerja:</div>
                <ul class="mb-3">
                    @forelse($permit->workers as $w)
                        <li>{{ $w->name }} <span class="text-muted">({{ $w->position ?? 'Pekerja' }})</span></li>
                    @empty
                        <li class="text-muted">Belum ada pekerja dipilih</li>
                    @endforelse
                </ul>
                <div class="fw-semibold mb-2">Peralatan Terdaftar:</div>
                <ul class="mb-0">
                    @forelse($permit->equipment as $eq)
                        <li><span class="font-mono">{{ $eq->code }}</span> - {{ $eq->name }}</li>
                    @empty
                        <li class="text-muted">Tidak ada peralatan khusus</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Gas Readings untuk Confined Space --}}
@if($permit->permitType->requires_gas_test)
<div class="hsse-card mb-4">
    <div class="hsse-card-header fw-bold d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-wind text-warning me-1" aria-hidden="true"></i> Pengukuran Gas Ruang Terbatas (Interval: {{ $permit->permitType->gas_interval_minutes }} menit)</span>
    </div>
    <div class="hsse-card-body">
        @can('permit.gas_reading')
        <form method="POST" action="{{ route('permits.gas-readings.store', $permit) }}" class="row g-2 mb-4 hsse-panel-subtle">
            @csrf
            <div class="col-6 col-md-2">
                <label class="form-label">Fase</label>
                <select name="reading_phase" class="form-select">
                    <option value="initial">Awal</option>
                    <option value="periodic" selected>Berkala (2 Jam)</option>
                    <option value="post_suspend">Pasca Suspend</option>
                </select>
            </div>
            <div class="col-6 col-md-1"><label class="form-label">O2 %</label><input type="number" step="0.1" name="o2_percent" value="20.9" class="form-control tabular-nums" required></div>
            <div class="col-6 col-md-1"><label class="form-label">LEL %</label><input type="number" step="0.1" name="lel_percent" value="0" class="form-control tabular-nums" required></div>
            <div class="col-6 col-md-1"><label class="form-label">CO ppm</label><input type="number" step="0.1" name="co_ppm" value="0" class="form-control tabular-nums" required></div>
            <div class="col-6 col-md-1"><label class="form-label">H2S ppm</label><input type="number" step="0.1" name="h2s_ppm" value="0" class="form-control tabular-nums" required></div>
            <div class="col-6 col-md-2"><label class="form-label">Alat Ukur</label><input type="text" name="instrument_model" class="form-control" placeholder="MultiGas"></div>
            <div class="col-6 col-md-2"><label class="form-label">Penguji</label><input type="text" name="tester_name" value="{{ auth()->user()->name }}" class="form-control" required></div>
            <div class="col-12 col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Catat Hasil Gas</button>
            </div>
        </form>
        @endcan

        <table class="table hsse-table hsse-table-stack mb-0">
            <thead><tr><th>Waktu</th><th>Fase</th><th>O2 (%)</th><th>LEL (%)</th><th>CO (ppm)</th><th>H2S (ppm)</th><th>Penguji</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($permit->gasReadings as $gr)
                <tr>
                    <td data-label="Waktu" class="tabular-nums">{{ $gr->measured_at->format('d/m/Y H:i') }}</td>
                    <td data-label="Fase">{{ $gr->reading_phase }}</td>
                    <td data-label="O2 (%)" class="tabular-nums">{{ $gr->o2_percent }}</td>
                    <td data-label="LEL (%)" class="tabular-nums">{{ $gr->lel_percent }}</td>
                    <td data-label="CO (ppm)" class="tabular-nums">{{ $gr->co_ppm }}</td>
                    <td data-label="H2S (ppm)" class="tabular-nums">{{ $gr->h2s_ppm }}</td>
                    <td data-label="Penguji">{{ $gr->tester_name }}</td>
                    <td data-label="Status"><x-status-badge :status="$gr->is_safe ? 'Aman' : 'Tidak Aman'" /></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-3">Belum ada catatan pengukuran gas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Checklist --}}
@if($permit->checklistAnswers->count())
<div class="hsse-card mb-4">
    <div class="hsse-card-header fw-bold">Checklist Persyaratan Keselamatan</div>
    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>Kode</th><th>Pertanyaan</th><th>Jawaban</th><th>Catatan</th></tr></thead>
        <tbody>
            @foreach($permit->checklistAnswers as $ans)
            <tr>
                <td data-label="Kode" class="font-mono">{{ $ans->item->item_code ?? '-' }}</td>
                <td data-label="Pertanyaan">{{ $ans->item->question_text ?? '-' }}</td>
                <td data-label="Jawaban"><x-status-badge :status="$ans->answer === 'Yes' ? 'Layak' : ($ans->answer === 'No' ? 'Tidak Layak' : 'Draft')" /> <span class="ms-1 small">({{ $ans->answer }})</span></td>
                <td data-label="Catatan">{{ $ans->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Keputusan HSSE / SPV --}}
@can('permit.review_hsse')
@if(in_array($permit->status, ['Diajukan', 'Dalam Review HSSE']))
<div class="hsse-card mb-4">
    <div class="hsse-card-header fw-bold">Review &amp; Keputusan Petugas HSSE</div>
    <div class="hsse-card-body">
        <form method="POST" action="{{ route('permits.review-hsse', $permit) }}" class="row g-3" id="hsseReviewPermitForm">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Keputusan HSSE</label>
                <select name="decision" id="hssePermitDecision" class="form-select">
                    <option value="approved">Setujui Izin Kerja (Approve)</option>
                    <option value="revision">Kembalikan untuk Revisi</option>
                    <option value="rejected">Tolak Pengajuan Izin Kerja</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Catatan Review</label>
                <input type="text" name="comments" class="form-control" placeholder="Tuliskan catatan review HSSE...">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Proses Keputusan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endcan

@can('permit.approve_spv')
@if($permit->status === 'Menunggu SPV')
<div class="hsse-card mb-4">
    <div class="hsse-card-header fw-bold">Persetujuan Akhir SPV Area Kerja</div>
    <div class="hsse-card-body">
        <form method="POST" action="{{ route('permits.approve-spv', $permit) }}" class="row g-3"
              data-confirm-title="Konfirmasi Persetujuan SPV Area"
              data-confirm-message="Setelah disetujui, izin kerja berstatus Aktif dan pekerjaan dapat dimulai di area Anda."
              data-confirm-action="Ya, Proses Keputusan SPV">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Keputusan SPV Area</label>
                <select name="decision" class="form-select">
                    <option value="approved">Setujui &amp; Aktifkan Izin Kerja</option>
                    <option value="rejected">Tolak Izin Kerja</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Catatan SPV Area</label>
                <input type="text" name="comments" class="form-control" placeholder="Konfirmasi kondisi area / LOTO...">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Setujui Izin Kerja</button>
            </div>
        </form>
    </div>
</div>
@endif
@endcan

{{-- Perpanjangan & Penutupan --}}
@if(in_array($permit->status, ['Aktif', 'Suspend']))
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-bold">Perpanjangan Masa Berlaku</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('permits.extensions.store', $permit) }}" class="row g-2">
                    @csrf
                    <div class="col-6"><label class="form-label">Tgl Selesai Baru</label><input type="date" name="new_end_date" class="form-control" required></div>
                    <div class="col-6"><label class="form-label">Jam Selesai Baru</label><input type="time" name="new_end_time" class="form-control"></div>
                    <div class="col-12"><input type="text" name="reason" class="form-control" placeholder="Alasan perpanjangan..." required></div>
                    <div class="col-12"><button type="submit" class="btn btn-outline-secondary">Ajukan Perpanjangan</button></div>
                </form>

                @if($permit->extensions->count())
                <hr class="my-3">
                <div class="small fw-semibold mb-2">Riwayat Perpanjangan:</div>
                @foreach($permit->extensions as $ext)
                <div class="hsse-panel-subtle mb-2 small">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>s/d <strong class="tabular-nums">{{ $ext->new_end_date->format('d/m/Y') }} {{ $ext->new_end_time }}</strong></span>
                        <x-status-badge :status="$ext->status === 'approved' ? 'Disetujui' : ($ext->status === 'rejected' ? 'Ditolak' : 'Diajukan')" />
                    </div>
                    <div class="text-muted mt-1">{{ $ext->reason }} (oleh {{ $ext->requester->name ?? '-' }})</div>
                    @if($ext->status === 'pending')
                        @can('permit.review_hsse')
                        <div class="d-flex gap-2 mt-2">
                            <form method="POST" action="{{ route('permits.extensions.decide', [$permit, $ext]) }}">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-primary">Setujui Perpanjangan</button>
                            </form>
                            <form method="POST" action="{{ route('permits.extensions.decide', [$permit, $ext]) }}"
                                  data-confirm-title="Tolak Perpanjangan?"
                                  data-confirm-message="Permintaan perpanjangan waktu ini akan ditolak."
                                  data-confirm-action="Ya, Tolak"
                                  data-confirm-tone="danger">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-danger-action">Tolak</button>
                            </form>
                        </div>
                        @endcan
                    @endif
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="hsse-card h-100">
            <div class="hsse-card-header fw-bold">Penutupan Izin Kerja (Closure)</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('permits.close', $permit) }}"
                      data-confirm-title="Tutup Izin Kerja Permanen?"
                      data-confirm-message="Setelah ditutup, izin kerja tidak dapat diaktifkan lagi. Pastikan pemeriksaan pascapekerjaan selesai dan area aman."
                      data-confirm-action="Ya, Tutup Izin Kerja"
                      data-confirm-tone="danger">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Catatan Pemeriksaan Pascapekerjaan <span class="text-danger">*</span></label>
                        <textarea name="closure_notes" class="form-control" rows="3" placeholder="Pastikan housekeeping bersih, LOTO dilepas, dan kondisi aman..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger-action">Verifikasi &amp; Tutup Izin Kerja</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Kronologi Keputusan --}}
<div class="hsse-card">
    <div class="hsse-card-header fw-bold">Riwayat Persetujuan &amp; Tanda Tangan Digital</div>
    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>Waktu</th><th>Tahap</th><th>Oleh</th><th>Peran</th><th>Keputusan</th><th>Catatan</th></tr></thead>
        <tbody>
            @forelse($permit->approvals as $ap)
            <tr>
                <td data-label="Waktu" class="tabular-nums">{{ $ap->decided_at->format('d/m/Y H:i') }}</td>
                <td data-label="Tahap">{{ $ap->stage }}</td>
                <td data-label="Oleh">{{ $ap->approver->name ?? '-' }}</td>
                <td data-label="Peran">{{ $ap->role_name }}</td>
                <td data-label="Keputusan"><x-status-badge :status="$ap->decision" /></td>
                <td data-label="Catatan">{{ $ap->comments ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat keputusan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('hssePermitDecision')?.addEventListener('change', function () {
    const form = document.getElementById('hsseReviewPermitForm');
    if (this.value === 'rejected') {
        form.dataset.confirmTitle = 'Tolak Pengajuan Izin Kerja?';
        form.dataset.confirmMessage = 'Pengajuan izin kerja ini akan ditolak secara permanen dan pemohon harus membuat pengajuan baru.';
        form.dataset.confirmAction = 'Ya, Tolak Izin Kerja';
        form.dataset.confirmTone = 'danger';
    } else {
        delete form.dataset.confirmMessage;
    }
});
</script>
@endpush
