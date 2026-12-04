@extends('layouts.app')
@section('title', 'Master Jenis Pekerjaan')
@section('page_title', 'Master Jenis Pekerjaan')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Tambah Jenis Pekerjaan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.work-types.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Kode</label><input type="text" name="code" class="form-control form-control-sm" required></div>
                    <div class="mb-3"><label class="form-label small">Nama Pekerjaan</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="small fw-semibold mb-2">Persyaratan Wajib:</div>
                    @foreach([
                        'requires_jsa' => 'Wajib JSA',
                        'requires_hira' => 'Wajib HIRA',
                        'requires_hot_work' => 'Wajib Permit Hot Work',
                        'requires_confined_space' => 'Wajib Permit Confined Space',
                        'requires_working_at_height' => 'Wajib Permit Working at Height',
                        'requires_excavation' => 'Wajib Permit Excavation',
                        'requires_painting' => 'Wajib Permit Painting',
                    ] as $field => $label)
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="{{ $field }}" value="1" id="{{ $field }}" @checked(in_array($field, ['requires_jsa','requires_hira']))>
                        <label class="form-check-label small" for="{{ $field }}">{{ $label }}</label>
                    </div>
                    @endforeach
                    <button class="btn btn-primary btn-sm w-100 mt-3">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Daftar Jenis Pekerjaan</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Syarat Dokumen & Permit Khusus</th></tr></thead>
                    <tbody>
                        @foreach($workTypes as $wt)
                        <tr>
                            <td class="fw-semibold">{{ $wt->code }}</td>
                            <td>{{ $wt->name }}</td>
                            <td>
                                @if($wt->requires_jsa)<span class="badge bg-primary">JSA</span>@endif
                                @if($wt->requires_hira)<span class="badge bg-info">HIRA</span>@endif
                                @if($wt->requires_hot_work)<span class="badge bg-danger">Hot Work</span>@endif
                                @if($wt->requires_confined_space)<span class="badge bg-warning text-dark">Confined Space</span>@endif
                                @if($wt->requires_working_at_height)<span class="badge bg-secondary">WAH</span>@endif
                                @if($wt->requires_excavation)<span class="badge bg-dark">Excavation</span>@endif
                                @if($wt->requires_painting)<span class="badge bg-success">Painting</span>@endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $workTypes->links() }}</div>
        </div>
    </div>
</div>
@endsection
