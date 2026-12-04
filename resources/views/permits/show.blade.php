@extends('layouts.app')
@section('title', $permit->permit_number)
@section('page_title', 'Detail Permit: ' . $permit->permit_number)

@section('content')
<div class="card mb-3">
    <div class="card-body d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h5 class="fw-bold mb-0">{{ $permit->work_title }}</h5>
                <span class="badge bg-{{ $permit->status === 'Aktif' ? 'success' : (in_array($permit->status, ['Suspend','Ditolak']) ? 'danger' : 'warning text-dark') }}">{{ $permit->status }}</span>
            </div>
            <div class="small text-muted">
                No: <strong>{{ $permit->permit_number }}</strong> | Jenis: {{ $permit->permitType->name }} |
                Template: {{ $permit->template->document_number ?? '-' }} |
                Masa Berlaku: {{ $permit->start_date->format('d/m/Y') }} s/d {{ $permit->end_date->format('d/m/Y') }}
            </div>
        </div>
        <div class="d-flex gap-2">
            @if(in_array($permit->status, ['Draft', 'Perlu Revisi']))
            <form method="POST" action="{{ route('permits.submit', $permit) }}">@csrf<button class="btn btn-sm btn-primary">Ajukan ke HSSE</button></form>
            @endif
            @if($permit->canGeneratePdf())
            <a href="{{ route('permits.pdf', $permit) }}" target="_blank" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-pdf"></i> Cetak PDF</a>
            @endif
        </div>
    </div>
</div>

@php
    $steps = ['Draft', 'Diajukan', 'Menunggu SPV', 'Aktif', 'Ditutup'];
    $statusMap = [
        'Draft' => 0, 'Perlu Revisi' => 1, 'Diajukan' => 1, 'Dalam Review HSSE' => 1,
        'Disetujui HSSE' => 2, 'Menunggu SPV' => 2, 'Aktif' => 3, 'Suspend' => 3,
        'Menunggu Penutupan' => 3, 'Ditutup' => 4, 'Ditolak' => 1,
    ];
    $currentStep = $statusMap[$permit->status] ?? 0;
@endphp
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            @foreach($steps as $idx => $stepLabel)
                <div class="d-flex align-items-center gap-2 {{ $idx <= $currentStep ? 'text-primary fw-semibold' : 'text-muted' }}">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center {{ $idx < $currentStep ? 'bg-success text-white' : ($idx === $currentStep ? 'bg-primary text-white' : 'bg-light border text-muted') }}" style="width: 26px; height: 26px; font-size: 0.78rem;">
                        @if($idx < $currentStep)<i class="bi bi-check-lg"></i>@else{{ $idx + 1 }}@endif
                    </span>
                    <span class="small">{{ $stepLabel }}</span>
                </div>
                @if(!$loop->last)
                    <div class="flex-grow-1 border-top d-none d-md-block mx-2 {{ $idx < $currentStep ? 'border-success' : '' }}"></div>
                @endif
            @endforeach
        </div>
        @if(in_array($permit->status, ['Perlu Revisi', 'Suspend', 'Ditolak']))
            <div class="alert alert-{{ $permit->status === 'Perlu Revisi' ? 'warning' : 'danger' }} py-2 px-3 mt-3 mb-0 small">
                <strong>Status Khusus ({{ $permit->status }}):</strong>
                @if($permit->status === 'Suspend')
                    Pekerjaan dihentikan sementara. Lakukan evaluasi HSSE dan pengukuran gas ulang sebelum mengaktifkan kembali.
                @elseif($permit->status === 'Perlu Revisi')
                    {{ $permit->revisions->first()?->notes ?? 'Silakan perbaiki pengajuan dan ajukan ulang.' }}
                @else
                    Pengajuan permit ditolak.
                @endif
            </div>
        @endif
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Informasi Pekerjaan & Referensi</div>
            <div class="card-body small">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="160">Perusahaan</th><td>{{ $permit->company->name ?? '-' }}</td></tr>
                    <tr><th>Area / Lokasi</th><td>{{ $permit->area->name ?? '-' }} ({{ $permit->exact_location ?? '-' }})</td></tr>
                    <tr><th>PIC Vendor</th><td>{{ $permit->vendor_pic_name }}</td></tr>
                    <tr><th>JSA Terkait</th><td>@if($permit->jsa)<a href="{{ route('jsas.show', $permit->jsa) }}">{{ $permit->jsa->document_number }}</a>@else - @endif</td></tr>
                    <tr><th>HIRA Terkait</th><td>@if($permit->hira)<a href="{{ route('hiras.show', $permit->hira) }}">{{ $permit->hira->document_number }}</a>@else - @endif</td></tr>
                    @if($permit->parentPermit)
                    <tr><th>Permit Induk</th><td><a href="{{ route('permits.show', $permit->parentPermit) }}">{{ $permit->parentPermit->permit_number }}</a></td></tr>
                    @endif
                    @if($permit->relatedSpecialPermits->count())
                    <tr><th>Permit Khusus</th><td>
                        @foreach($permit->relatedSpecialPermits as $sp)
                            <a href="{{ route('permits.show', $sp) }}" class="badge bg-info-subtle text-info text-decoration-none">{{ $sp->permit_number }} ({{ $sp->status }})</a>
                        @endforeach
                    </td></tr>
                    @endif
                    <tr><th>Deskripsi</th><td>{{ $permit->work_description }}</td></tr>
                    <tr><th>APD & Fasilitas</th><td>{{ implode(', ', $permit->ppe_facilities ?? []) ?: '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Tenaga Kerja ({{ $permit->workers->count() }}) & Peralatan</div>
            <div class="card-body small">
                <div class="mb-2 fw-semibold">Pekerja:</div>
                <ul class="mb-3">
                    @forelse($permit->workers as $w)
                        <li>{{ $w->name }} ({{ $w->position ?? 'Pekerja' }})</li>
                    @empty
                        <li class="text-muted">Belum ada pekerja dipilih</li>
                    @endforelse
                </ul>
                <div class="mb-2 fw-semibold">Peralatan:</div>
                <ul class="mb-0">
                    @forelse($permit->equipment as $eq)
                        <li>{{ $eq->code }} - {{ $eq->name }}</li>
                    @empty
                        <li class="text-muted">Tidak ada peralatan khusus</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

@if($permit->permitType->requires_gas_test)
<div class="card mb-3 border-warning">
    <div class="card-header bg-warning-subtle fw-semibold d-flex justify-content-between align-items-center">
        <span><i class="bi bi-wind"></i> Pengukuran Gas Ruang Terbatas (Interval: {{ $permit->permitType->gas_interval_minutes }} menit)</span>
    </div>
    <div class="card-body">
        @can('permit.gas_reading')
        <form method="POST" action="{{ route('permits.gas-readings.store', $permit) }}" class="row g-2 mb-3">
            @csrf
            <div class="col-md-2">
                <label class="form-label small">Fase</label>
                <select name="reading_phase" class="form-select form-select-sm">
                    <option value="initial">Awal</option>
                    <option value="periodic" selected>Berkala (2 Jam)</option>
                    <option value="post_suspend">Pasca Suspend</option>
                </select>
            </div>
            <div class="col-md-1"><label class="form-label small">O2 (%)</label><input type="number" step="0.1" name="o2_percent" value="20.9" class="form-control form-control-sm" required></div>
            <div class="col-md-1"><label class="form-label small">LEL (%)</label><input type="number" step="0.1" name="lel_percent" value="0" class="form-control form-control-sm" required></div>
            <div class="col-md-1"><label class="form-label small">CO (ppm)</label><input type="number" step="0.1" name="co_ppm" value="0" class="form-control form-control-sm" required></div>
            <div class="col-md-1"><label class="form-label small">H2S (ppm)</label><input type="number" step="0.1" name="h2s_ppm" value="0" class="form-control form-control-sm" required></div>
            <div class="col-md-2"><label class="form-label small">Alat Ukur / Serial</label><input type="text" name="instrument_model" class="form-control form-control-sm" placeholder="MultiGas"></div>
            <div class="col-md-2"><label class="form-label small">Penguji Gas</label><input type="text" name="tester_name" value="{{ auth()->user()->name }}" class="form-control form-control-sm" required></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-warning btn-sm w-100 fw-semibold">Catat Hasil Gas</button></div>
        </form>
        @endcan
        <div class="table-responsive">
            <table class="table table-sm table-bordered mb-0 small">
                <thead class="table-light"><tr><th>Waktu</th><th>Fase</th><th>O2 (%)</th><th>LEL (%)</th><th>CO (ppm)</th><th>H2S (ppm)</th><th>Penguji</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($permit->gasReadings as $gr)
                    <tr class="{{ $gr->is_safe ? '' : 'table-danger' }}">
                        <td>{{ $gr->measured_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $gr->reading_phase }}</td>
                        <td>{{ $gr->o2_percent }}</td>
                        <td>{{ $gr->lel_percent }}</td>
                        <td>{{ $gr->co_ppm }}</td>
                        <td>{{ $gr->h2s_ppm }}</td>
                        <td>{{ $gr->tester_name }}</td>
                        <td>{!! $gr->is_safe ? '<span class="badge bg-success">Aman</span>' : '<span class="badge bg-danger">Tidak Aman</span>' !!}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted">Belum ada catatan pengukuran gas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@if($permit->checklistAnswers->count())
<div class="card mb-3">
    <div class="card-header bg-white fw-semibold">Checklist Keselamatan</div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered mb-0 small">
            <thead class="table-light"><tr><th>Kode</th><th>Pertanyaan</th><th>Jawaban</th><th>Catatan</th></tr></thead>
            <tbody>
                @foreach($permit->checklistAnswers as $ans)
                <tr>
                    <td>{{ $ans->item->item_code ?? '-' }}</td>
                    <td>{{ $ans->item->question_text ?? '-' }}</td>
                    <td><span class="badge bg-{{ $ans->answer === 'Yes' ? 'success' : ($ans->answer === 'No' ? 'danger' : 'secondary') }}">{{ $ans->answer }}</span></td>
                    <td>{{ $ans->notes }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@can('permit.review_hsse')
@if(in_array($permit->status, ['Diajukan', 'Dalam Review HSSE']))
<div class="card mb-3 border-primary">
    <div class="card-header bg-primary-subtle fw-semibold">Review & Keputusan HSSE</div>
    <div class="card-body">
        <form method="POST" action="{{ route('permits.review-hsse', $permit) }}" class="row g-2">
            @csrf
            <div class="col-md-3">
                <select name="decision" class="form-select form-select-sm">
                    <option value="approved">Setujui (Approved)</option>
                    <option value="revision">Minta Revisi</option>
                    <option value="rejected">Tolak</option>
                </select>
            </div>
            <div class="col-md-7"><input type="text" name="comments" class="form-control form-control-sm" placeholder="Catatan review HSSE..."></div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Proses HSSE</button></div>
        </form>
    </div>
</div>
@endif
@endcan

@can('permit.approve_spv')
@if($permit->status === 'Menunggu SPV')
<div class="card mb-3 border-success">
    <div class="card-header bg-success-subtle fw-semibold">Persetujuan SPV Area Kerja</div>
    <div class="card-body">
        <form method="POST" action="{{ route('permits.approve-spv', $permit) }}" class="row g-2">
            @csrf
            <div class="col-md-3">
                <select name="decision" class="form-select form-select-sm">
                    <option value="approved">Setujui & Aktifkan Permit</option>
                    <option value="rejected">Tolak</option>
                </select>
            </div>
            <div class="col-md-7"><input type="text" name="comments" class="form-control form-control-sm" placeholder="Catatan SPV Area..."></div>
            <div class="col-md-2"><button class="btn btn-success btn-sm w-100">Simpan Keputusan</button></div>
        </form>
    </div>
</div>
@endif
@endcan

@if(in_array($permit->status, ['Aktif', 'Suspend']))
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Perpanjangan Masa Berlaku</div>
            <div class="card-body">
                <form method="POST" action="{{ route('permits.extensions.store', $permit) }}" class="row g-2">
                    @csrf
                    <div class="col-md-6"><label class="form-label small">Tanggal Selesai Baru</label><input type="date" name="new_end_date" class="form-control form-control-sm" required></div>
                    <div class="col-md-6"><label class="form-label small">Jam Selesai Baru</label><input type="time" name="new_end_time" class="form-control form-control-sm"></div>
                    <div class="col-12"><input type="text" name="reason" class="form-control form-control-sm" placeholder="Alasan perpanjangan..." required></div>
                    <div class="col-12"><button class="btn btn-outline-primary btn-sm">Ajukan Perpanjangan</button></div>
                </form>
                @if($permit->extensions->count())
                <hr class="my-3">
                <div class="small fw-semibold mb-2">Riwayat Perpanjangan:</div>
                @foreach($permit->extensions as $ext)
                <div class="border rounded p-2 mb-2 small bg-light">
                    <div class="d-flex justify-content-between">
                        <span>s/d <strong>{{ $ext->new_end_date->format('d/m/Y') }} {{ $ext->new_end_time }}</strong></span>
                        <span class="badge bg-{{ $ext->status === 'approved' ? 'success' : ($ext->status === 'rejected' ? 'danger' : 'warning text-dark') }}">{{ strtoupper($ext->status) }}</span>
                    </div>
                    <div class="text-muted">{{ $ext->reason }} (oleh {{ $ext->requester->name ?? '-' }})</div>
                    @if($ext->status === 'pending')
                        @can('permit.review_hsse')
                        <div class="d-flex gap-1 mt-2">
                            <form method="POST" action="{{ route('permits.extensions.decide', [$permit, $ext]) }}">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button class="btn btn-xs btn-success btn-sm">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('permits.extensions.decide', [$permit, $ext]) }}">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button class="btn btn-xs btn-danger btn-sm">Tolak</button>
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
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Penutupan Permit (Closure)</div>
            <div class="card-body">
                <form method="POST" action="{{ route('permits.close', $permit) }}">
                    @csrf
                    <div class="mb-2"><textarea name="closure_notes" class="form-control form-control-sm" rows="2" placeholder="Catatan pemeriksaan pascapekerjaan, kondisi aman & bersih..." required></textarea></div>
                    <button class="btn btn-dark btn-sm">Verifikasi & Tutup Permit</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header bg-white fw-semibold">Riwayat Persetujuan & Tanda Tangan Digital</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0 small">
            <thead class="table-light"><tr><th>Waktu</th><th>Tahap</th><th>Oleh</th><th>Peran</th><th>Keputusan</th><th>Catatan</th></tr></thead>
            <tbody>
                @forelse($permit->approvals as $ap)
                <tr>
                    <td>{{ $ap->decided_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $ap->stage }}</td>
                    <td>{{ $ap->approver->name ?? '-' }}</td>
                    <td>{{ $ap->role_name }}</td>
                    <td><span class="badge bg-info-subtle text-info">{{ $ap->decision }}</span></td>
                    <td>{{ $ap->comments }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat keputusan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
