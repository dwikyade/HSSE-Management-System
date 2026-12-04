@extends('layouts.app')
@section('title', 'Master Pekerja & SIO')
@section('page_title', 'Master Pekerja & Sertifikasi (SIO)')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Tambah Pekerja</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.workers.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Perusahaan</label>
                        <select name="company_id" class="form-select form-select-sm" required>
                            @foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small">ID Karyawan / NIK</label><input type="text" name="employee_id" class="form-control form-control-sm"></div>
                    <div class="mb-2"><label class="form-label small">Nama Lengkap</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Jabatan / Keahlian</label><input type="text" name="position" class="form-control form-control-sm"></div>
                    <div class="mb-3"><label class="form-label small">Telepon</label><input type="text" name="phone" class="form-control form-control-sm"></div>
                    <button class="btn btn-primary btn-sm w-100">Simpan Pekerja</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Daftar Pekerja</span>
                <form class="d-flex gap-2" method="GET">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama/NIK...">
                    <button class="btn btn-sm btn-outline-secondary">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Nama</th><th>Perusahaan</th><th>Jabatan</th><th>Sertifikasi / SIO</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($workers as $w)
                        <tr>
                            <td class="fw-semibold">{{ $w->name }} <div class="text-muted fw-normal">{{ $w->employee_id }}</div></td>
                            <td>{{ $w->company->name ?? '-' }}</td>
                            <td>{{ $w->position }}</td>
                            <td>
                                @foreach($w->certifications as $cert)
                                    <span class="badge bg-info-subtle text-info d-block mb-1 text-start">
                                        {{ $cert->certificate_type }} ({{ $cert->certificate_number }})
                                        @if($cert->expiry_date) - Exp: {{ $cert->expiry_date->format('d/m/Y') }} @endif
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <button class="btn btn-xs btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#certModal{{ $w->id }}">+ SIO</button>
                                <div class="modal fade" id="certModal{{ $w->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-sm">
                                        <form class="modal-content" method="POST" action="{{ route('master.workers.certifications.store', $w) }}">
                                            @csrf
                                            <div class="modal-header"><h6 class="modal-title">Tambah SIO - {{ $w->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <div class="mb-2"><label class="form-label small">Jenis Sertifikat/SIO</label><input type="text" name="certificate_type" class="form-control form-control-sm" placeholder="SIO Forklift" required></div>
                                                <div class="mb-2"><label class="form-label small">Nomor</label><input type="text" name="certificate_number" class="form-control form-control-sm" required></div>
                                                <div class="mb-2"><label class="form-label small">Tgl Terbit</label><input type="date" name="issued_date" class="form-control form-control-sm"></div>
                                                <div class="mb-2"><label class="form-label small">Tgl Berakhir</label><input type="date" name="expiry_date" class="form-control form-control-sm"></div>
                                            </div>
                                            <div class="modal-footer"><button class="btn btn-primary btn-sm">Simpan</button></div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $workers->links() }}</div>
        </div>
    </div>
</div>
@endsection
