@extends('layouts.app')
@section('title', 'Master Perusahaan')
@section('page_title', 'Master Perusahaan / Subkontraktor')

@section('content')
<div class="row g-4">
    @can('master.manage')
    <div class="col-lg-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Tambah Perusahaan</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('master.companies.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Kode <span class="text-danger">*</span></label><input type="text" name="code" class="form-control" required></div>
                    <div><label class="form-label">Nama Perusahaan <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                    <div>
                        <label class="form-label">Tipe</label>
                        <select name="type" class="form-select"><option value="subcontractor">Subkontraktor</option><option value="internal">Internal</option></select>
                    </div>
                    <div><label class="form-label">PIC</label><input type="text" name="pic_name" class="form-control"></div>
                    <div><label class="form-label">Telepon</label><input type="text" name="pic_phone" class="form-control"></div>
                    <div><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                    <div><label class="form-label">Alamat</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Perusahaan</button>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <div class="@can('master.manage') col-lg-8 @else col-12 @endcan">
        <div class="hsse-card">
            <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="fw-bold">Daftar Perusahaan</span>
                <form class="d-flex gap-2" method="GET">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kode...">
                    <button type="submit" class="btn btn-outline-secondary">Cari</button>
                </form>
            </div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Kode</th><th>Nama</th><th>Tipe</th><th>PIC</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($companies as $c)
                    <tr>
                        <td data-label="Kode" class="font-mono fw-semibold">{{ $c->code }}</td>
                        <td data-label="Nama">{{ $c->name }}</td>
                        <td data-label="Tipe"><span class="hsse-badge hsse-badge-info">{{ $c->type }}</span></td>
                        <td data-label="PIC">{{ $c->pic_name }} ({{ $c->pic_phone }})</td>
                        <td data-label="Status"><x-status-badge :status="$c->is_active ? 'Aktif' : 'Dibatalkan'" /></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-0"><x-empty-state icon="bi-building" title="Belum ada perusahaan" description="Tambahkan perusahaan internal atau subkontraktor untuk memulai." /></td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($companies->hasPages())<div class="hsse-card-body border-top">{{ $companies->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
