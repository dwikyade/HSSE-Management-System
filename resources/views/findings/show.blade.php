@extends('layouts.app')
@section('title', $finding->finding_number)
@section('page_title', 'Detail Temuan & Corrective Action')

@section('breadcrumbs')
    <x-breadcrumb :items="[
        ['label' => 'Temuan & CA', 'url' => route('findings.index')],
        ['label' => $finding->finding_number],
    ]" />
@endsection

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
            <div>
                <div class="font-mono text-muted small mb-1">{{ $finding->finding_number }}</div>
                <h2 class="h5 fw-bold mb-2">{{ $finding->title }}</h2>
                <div class="d-flex flex-wrap gap-2">
                    <x-status-badge :status="$finding->priority" />
                    <x-status-badge :status="$finding->status" />
                </div>
            </div>
            <a href="{{ route('findings.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Daftar
            </a>
        </div>

        <div class="row g-3 pt-3 border-top small">
            <div class="col-6 col-md-3">
                <div class="text-muted">Sumber Temuan</div>
                <div class="fw-semibold">{{ $finding->source_type }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">Area</div>
                <div class="fw-semibold">{{ $finding->area->name ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">Pelapor</div>
                <div class="fw-semibold">{{ $finding->reporter->name ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted">Dibuat Pada</div>
                <div class="fw-semibold">{{ $finding->created_at->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <div class="mt-3 pt-3 border-top">
            <div class="small text-muted mb-1">Deskripsi Temuan</div>
            <p class="mb-0">{{ $finding->description }}</p>
        </div>
    </div>
</div>

@foreach($finding->correctiveActions as $ca)
@php
    $overdueDays = ($ca->status !== 'Closed' && $ca->due_date->isPast())
        ? $ca->due_date->diffInDays(now()->startOfDay())
        : 0;
@endphp
<div class="hsse-card mb-4">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="font-mono fw-bold">{{ $ca->action_number }}</span>
            <x-status-badge :status="$ca->status" />
            @if($overdueDays > 0)
                <span class="hsse-badge hsse-badge-danger">
                    <i class="bi bi-clock-history" aria-hidden="true"></i> Terlambat {{ $overdueDays }} hari
                </span>
            @endif
        </div>
        <div class="small text-muted">
            PIC: <strong>{{ $ca->pic->name }}</strong> | Tenggat: <strong class="tabular-nums">{{ $ca->due_date->format('d/m/Y') }}</strong>
        </div>
    </div>

    <div class="hsse-card-body">
        <div class="mb-4">
            <div class="small text-muted mb-1">Tindakan Perbaikan yang Diwajibkan</div>
            <div class="fw-semibold">{{ $ca->action_description }}</div>
        </div>

        @if($ca->evidence_path)
            <div class="mb-4">
                <div class="small text-muted mb-1">Bukti Penyelesaian</div>
                <a href="{{ asset('storage/' . $ca->evidence_path) }}" target="_blank" class="btn btn-outline-secondary">
                    <i class="bi bi-paperclip" aria-hidden="true"></i> Lihat Lampiran Bukti
                </a>
            </div>
        @endif

        <div class="row g-4">
            @if($ca->status !== 'Closed')
            <div class="col-lg-6">
                @can('finding.update_progress')
                <form method="POST" action="{{ route('corrective-actions.progress', $ca) }}" enctype="multipart/form-data" class="hsse-panel-subtle mb-3">
                    @csrf
                    <h6 class="fw-bold mb-3">1. Pembaruan Progres oleh PIC</h6>
                    <div class="mb-3">
                        <label class="form-label">Status Progres</label>
                        <select name="status" class="form-select">
                            <option value="In Progress">Sedang Dikerjakan (In Progress)</option>
                            <option value="Submitted for Verification">Selesai — Ajukan Verifikasi HSSE</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Penyelesaian <span class="text-danger">*</span></label>
                        <textarea name="completion_notes" class="form-control" rows="2" placeholder="Jelaskan pekerjaan perbaikan yang sudah dilakukan..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unggah Foto / Dokumen Bukti</label>
                        <input type="file" name="evidence" accept="image/*,.pdf" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary w-100" data-loading-text="Mengirim progres...">
                        <i class="bi bi-send" aria-hidden="true"></i> Kirim Progres Perbaikan
                    </button>
                </form>
                @endcan

                @can('finding.verify')
                @if($ca->status === 'Submitted for Verification')
                <form method="POST" action="{{ route('corrective-actions.verify', $ca) }}" class="hsse-panel-subtle border"
                      data-confirm-title="Konfirmasi Verifikasi Corrective Action"
                      data-confirm-message="Pastikan bukti perbaikan telah diperiksa. Jika disetujui, tindakan korektif ini akan ditutup permanen (Closed)."
                      data-confirm-action="Ya, Proses Verifikasi">
                    @csrf
                    <h6 class="fw-bold mb-3">2. Verifikasi &amp; Penutupan oleh HSSE</h6>
                    <div class="mb-3">
                        <label class="form-label">Keputusan Verifikasi</label>
                        <select name="decision" class="form-select">
                            <option value="Closed">Setujui &amp; Tutup Kasus (Closed)</option>
                            <option value="Rework">Kembalikan untuk Perbaikan Ulang (Rework)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Verifikasi <span class="text-danger">*</span></label>
                        <textarea name="verification_notes" class="form-control" rows="2" placeholder="Catatan hasil pemeriksaan lapangan..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" data-loading-text="Memverifikasi...">
                        <i class="bi bi-patch-check" aria-hidden="true"></i> Verifikasi Tindakan Korektif
                    </button>
                </form>
                @endif
                @endcan
            </div>
            @endif

            <div class="{{ $ca->status !== 'Closed' ? 'col-lg-6' : 'col-12' }}">
                <h6 class="fw-bold mb-3">Kronologi Tindak Lanjut</h6>
                <div class="d-flex flex-column gap-3">
                    @forelse($ca->updates as $upd)
                        <div class="border-start border-3 border-primary ps-3 py-1">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-1">
                                <span class="fw-semibold small">{{ $upd->user->name }}</span>
                                <span class="small text-muted tabular-nums">{{ $upd->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="small mb-1">
                                <x-status-badge :status="$upd->status_to" />
                            </div>
                            <div class="small text-muted">{{ $upd->notes }}</div>
                        </div>
                    @empty
                        <div class="small text-muted">Belum ada catatan progres yang dikirim.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
