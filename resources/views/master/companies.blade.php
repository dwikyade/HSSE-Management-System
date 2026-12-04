@extends('layouts.app')
@section('title', 'Master Perusahaan')
@section('page_title', 'Master Perusahaan / Subkontraktor')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Tambah Perusahaan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.companies.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Kode</label><input type="text" name="code" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Nama Perusahaan</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small">Tipe</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="subcontractor">Subkontraktor</option>
                            <option value="internal">Internal</option>
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small">PIC</label><input type="text" name="pic_name" class="form-control form-control-sm"></div>
                    <div class="mb-2"><label class="form-label small">Telepon</label><input type="text" name="pic_phone" class="form-control form-control-sm"></div>
                    <div class="mb-2"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm"></div>
                    <div class="mb-3"><label class="form-label small">Alamat</label><textarea name="address" class="form-control form-control-sm" rows="2"></textarea></div>
                    <button class="btn btn-primary btn-sm w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Daftar Perusahaan</span>
                <form class="d-flex gap-2" method="GET">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari...">
                    <button class="btn btn-sm btn-outline-secondary">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Tipe</th><th>PIC</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($companies as $c)
                        <tr>
                            <td class="fw-semibold">{{ $c->code }}</td>
                            <td>{{ $c->name }}</td>
                            <td><span class="badge bg-info-subtle text-info">{{ $c->type }}</span></td>
                            <td>{{ $c->pic_name }} ({{ $c->pic_phone }})</td>
                            <td>{!! $c->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $companies->links() }}</div>
        </div>
    </div>
</div>
@endsection
