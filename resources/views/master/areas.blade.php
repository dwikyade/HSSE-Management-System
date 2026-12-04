@extends('layouts.app')
@section('title', 'Master Area & Lokasi')
@section('page_title', 'Master Area & Lokasi Kerja')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Tambah Area</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.areas.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Kode Area</label><input type="text" name="code" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Nama Area</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small">SPV Area</label>
                        <select name="spv_user_id" class="form-select form-select-sm">
                            <option value="">-- Pilih SPV --</option>
                            @foreach($supervisors as $spv)
                                <option value="{{ $spv->id }}">{{ $spv->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label small">Deskripsi</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
                    <button class="btn btn-primary btn-sm w-100">Simpan Area</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-white fw-semibold">Tambah Lokasi</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.locations.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Area</label>
                        <select name="area_id" class="form-select form-select-sm" required>
                            @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small">Kode Lokasi</label><input type="text" name="code" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Nama Lokasi</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <button class="btn btn-outline-primary btn-sm w-100">Simpan Lokasi</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Daftar Area & Lokasi</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Kode</th><th>Nama Area</th><th>SPV Area</th><th>Lokasi</th></tr></thead>
                    <tbody>
                        @foreach($areas as $area)
                        <tr>
                            <td class="fw-semibold">{{ $area->code }}</td>
                            <td>{{ $area->name }}</td>
                            <td>{{ $area->supervisor->name ?? '-' }}</td>
                            <td>
                                @foreach($area->locations as $loc)
                                    <span class="badge bg-light text-dark border">{{ $loc->name }}</span>
                                @endforeach
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $areas->links() }}</div>
        </div>
    </div>
</div>
@endsection
