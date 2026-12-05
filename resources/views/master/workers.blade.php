@extends('layouts.app')
@section('title', 'Master Pekerja & SIO')
@section('page_title', 'Master Pekerja & Sertifikasi (SIO)')

@section('content')
<div class="row g-4">
    @can('master.manage')
    <div class="col-lg-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Tambah Pekerja</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('master.workers.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Perusahaan</label><select name="company_id" class="form-select" required>@foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div><label class="form-label">ID Karyawan / NIK</label><input type="text" name="employee_id" class="form-control"></div>
                    <div><label class="form-label">Nama Lengkap <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                    <div><label class="form-label">Jabatan / Keahlian</label><input type="text" name="position" class="form-control"></div>
                    <div><label class="form-label">Telepon</label><input type="text" name="phone" class="form-control"></div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Data Pekerja</button>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <div class="@can('master.manage') col-lg-8 @else col-12 @endcan">
        <div class="hsse-card">
            <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="fw-bold">Daftar Pekerja</span>
                <form class="d-flex gap-2" method="GET">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / NIK...">
                    <button type="submit" class="btn btn-outline-secondary">Cari</button>
                </form>
            </div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Nama</th><th>Perusahaan</th><th>Jabatan</th><th>Sertifikasi / SIO</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($workers as $w)
                    <tr>
                        <td data-label="Nama"><div class="fw-semibold">{{ $w->name }}</div><div class="small text-muted font-mono">{{ $w->employee_id }}</div></td>
                        <td data-label="Perusahaan">{{ $w->company->name ?? '-' }}</td>
                        <td data-label="Jabatan">{{ $w->position }}</td>
                        <td data-label="SIO">
                            @foreach($w->certifications as $cert)
                                <div class="hsse-badge hsse-badge-info mb-1">
                                    <i class="bi bi-award"></i> {{ $cert->certificate_type }} ({{ $cert->certificate_number }})
                                    @if($cert->expiry_date) · Exp {{ $cert->expiry_date->format('d/m/Y') }} @endif
                                </div>
                            @endforeach
                        </td>
                        <td data-label="Aksi">
                            @can('master.manage')
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#certModal{{ $w->id }}">+ SIO</button>
                            <div class="modal fade" id="certModal{{ $w->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form class="modal-content" method="POST" action="{{ route('master.workers.certifications.store', $w) }}">
                                        @csrf
                                        <div class="modal-header"><h6 class="modal-title fw-bold">Tambah SIO - {{ $w->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body d-flex flex-column gap-3">
                                            <div><label class="form-label">Jenis Sertifikat/SIO</label><input type="text" name="certificate_type" class="form-control" placeholder="SIO Forklift" required></div>
                                            <div><label class="form-label">Nomor Sertifikat</label><input type="text" name="certificate_number" class="form-control" required></div>
                                            <div><label class="form-label">Tanggal Terbit</label><input type="date" name="issued_date" class="form-control"></div>
                                            <div><label class="form-label">Tanggal Berakhir</label><input type="date" name="expiry_date" class="form-control"></div>
                                        </div>
                                        <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan SIO</button></div>
                                    </form>
                                </div>
                            </div>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-0"><x-empty-state icon="bi-person-badge" title="Belum ada pekerja terdaftar" description="Daftarkan pekerja dan sertifikasi/SIO agar dapat dipilih pada izin kerja." /></td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($workers->hasPages())<div class="hsse-card-body border-top">{{ $workers->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
