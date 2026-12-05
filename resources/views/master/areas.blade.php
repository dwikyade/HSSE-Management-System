@extends('layouts.app')
@section('title', 'Master Area & Lokasi')
@section('page_title', 'Master Area & Lokasi Kerja')

@section('content')
<div class="row g-4">
    @can('master.manage')
    <div class="col-lg-4 d-flex flex-column gap-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Tambah Area Kerja</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('master.areas.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Kode Area <span class="text-danger">*</span></label><input type="text" name="code" class="form-control" required></div>
                    <div><label class="form-label">Nama Area <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                    <div>
                        <label class="form-label">SPV Area</label>
                        <select name="spv_user_id" class="form-select"><option value="">-- Pilih SPV --</option>@foreach($supervisors as $spv)<option value="{{ $spv->id }}">{{ $spv->name }}</option>@endforeach</select>
                    </div>
                    <div><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Area</button>
                </form>
            </div>
        </div>
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Tambah Lokasi Detail</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('master.locations.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Area</label><select name="area_id" class="form-select" required>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></div>
                    <div><label class="form-label">Kode Lokasi</label><input type="text" name="code" class="form-control" required></div>
                    <div><label class="form-label">Nama Lokasi</label><input type="text" name="name" class="form-control" required></div>
                    <button type="submit" class="btn btn-outline-secondary w-100">Simpan Lokasi</button>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <div class="@can('master.manage') col-lg-8 @else col-12 @endcan">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Daftar Area &amp; Lokasi</div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Kode</th><th>Nama Area</th><th>SPV Area</th><th>Lokasi</th></tr></thead>
                <tbody>
                    @forelse($areas as $area)
                    <tr>
                        <td data-label="Kode" class="font-mono fw-semibold">{{ $area->code }}</td>
                        <td data-label="Nama Area">{{ $area->name }}</td>
                        <td data-label="SPV">{{ $area->supervisor->name ?? '-' }}</td>
                        <td data-label="Lokasi">
                            @foreach($area->locations as $loc)
                                <span class="hsse-badge hsse-badge-neutral me-1">{{ $loc->name }}</span>
                            @endforeach
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-0"><x-empty-state icon="bi-geo-alt" title="Belum ada area kerja" description="Tambahkan area dan lokasi detail agar pelaporan serta inspeksi dapat ditargetkan." /></td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($areas->hasPages())<div class="hsse-card-body border-top">{{ $areas->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
