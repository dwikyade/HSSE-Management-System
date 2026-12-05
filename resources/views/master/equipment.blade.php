@extends('layouts.app')
@section('title', 'Master Peralatan')
@section('page_title', 'Master Peralatan & Alat Berat')

@section('content')
<div class="row g-4">
    @can('master.manage')
    <div class="col-lg-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Tambah Peralatan</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('master.equipment.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Kode Alat <span class="text-danger">*</span></label><input type="text" name="code" class="form-control" required></div>
                    <div><label class="form-label">Nama Peralatan <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select" required>
                            <option value="forklift">Forklift</option><option value="crane">Crane</option><option value="excavator">Excavator</option>
                            <option value="wire_rope">Wire Rope</option><option value="web_sling">Web Sling</option><option value="gas_detector">Gas Detector</option><option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div><label class="form-label">Perusahaan Pemilik</label><select name="company_id" class="form-select"><option value="">-- Pilih --</option>@foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div><label class="form-label">Area</label><select name="area_id" class="form-select"><option value="">-- Pilih --</option>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></div>
                    <div><label class="form-label">Merek / Tipe</label><input type="text" name="brand_model" class="form-control"></div>
                    <div><label class="form-label">Serial Number</label><input type="text" name="serial_number" class="form-control"></div>
                    <div><label class="form-label">Kapasitas</label><input type="text" name="capacity" class="form-control"></div>
                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select"><option value="available">Available</option><option value="in_use">In Use</option><option value="maintenance">Maintenance</option><option value="retired">Retired</option></select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Peralatan</button>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <div class="@can('master.manage') col-lg-8 @else col-12 @endcan">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Daftar Peralatan</div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Serial / Kapasitas</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($equipment as $eq)
                    <tr>
                        <td data-label="Kode" class="font-mono fw-semibold">{{ $eq->code }}</td>
                        <td data-label="Nama">{{ $eq->name }}<div class="small text-muted">{{ $eq->brand_model }}</div></td>
                        <td data-label="Kategori"><span class="hsse-badge hsse-badge-neutral">{{ $eq->category }}</span></td>
                        <td data-label="Serial">{{ $eq->serial_number ?? '-' }} / {{ $eq->capacity ?? '-' }}</td>
                        <td data-label="Status"><x-status-badge :status="$eq->status === 'available' ? 'Aktif' : ($eq->status === 'maintenance' ? 'Perlu Revisi' : 'Draft')" /> <span class="small ms-1">({{ $eq->status }})</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-0"><x-empty-state icon="bi-truck" title="Belum ada peralatan" description="Daftarkan alat berat, lifting gear, atau gas detector untuk diinspeksi." /></td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($equipment->hasPages())<div class="hsse-card-body border-top">{{ $equipment->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
