@extends('layouts.app')
@section('title', 'Master Peralatan')
@section('page_title', 'Master Peralatan & Alat Berat')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Tambah Peralatan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.equipment.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Kode Alat</label><input type="text" name="code" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Nama Peralatan</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small">Kategori</label>
                        <select name="category" class="form-select form-select-sm" required>
                            <option value="forklift">Forklift</option>
                            <option value="crane">Crane</option>
                            <option value="excavator">Excavator</option>
                            <option value="wire_rope">Wire Rope</option>
                            <option value="web_sling">Web Sling</option>
                            <option value="gas_detector">Gas Detector</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Perusahaan Pemilik</label>
                        <select name="company_id" class="form-select form-select-sm">
                            <option value="">-- Pilih --</option>
                            @foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Area</label>
                        <select name="area_id" class="form-select form-select-sm">
                            <option value="">-- Pilih --</option>
                            @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small">Merek / Tipe</label><input type="text" name="brand_model" class="form-control form-control-sm"></div>
                    <div class="mb-2"><label class="form-label small">Serial Number</label><input type="text" name="serial_number" class="form-control form-control-sm"></div>
                    <div class="mb-2"><label class="form-label small">Kapasitas</label><input type="text" name="capacity" class="form-control form-control-sm"></div>
                    <div class="mb-3">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="available">Available</option>
                            <option value="in_use">In Use</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="retired">Retired</option>
                        </select>
                    </div>
                    <button class="btn btn-primary btn-sm w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Daftar Peralatan</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Serial / Kapasitas</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($equipment as $eq)
                        <tr>
                            <td class="fw-semibold">{{ $eq->code }}</td>
                            <td>{{ $eq->name }}<div class="text-muted">{{ $eq->brand_model }}</div></td>
                            <td><span class="badge bg-secondary">{{ $eq->category }}</span></td>
                            <td>{{ $eq->serial_number ?? '-' }} / {{ $eq->capacity ?? '-' }}</td>
                            <td><span class="badge bg-info-subtle text-info">{{ $eq->status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $equipment->links() }}</div>
        </div>
    </div>
</div>
@endsection
