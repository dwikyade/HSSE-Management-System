@extends('layouts.app')
@section('title', 'Master Jenis Pekerjaan')
@section('page_title', 'Master Jenis Pekerjaan')

@section('content')
<div class="row g-4">
    @can('master.manage')
    <div class="col-lg-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Tambah Jenis Pekerjaan</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('master.work-types.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Kode <span class="text-danger">*</span></label><input type="text" name="code" class="form-control" required></div>
                    <div><label class="form-label">Nama Pekerjaan <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                    <div>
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
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Jenis Pekerjaan</button>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <div class="@can('master.manage') col-lg-8 @else col-12 @endcan">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Daftar Jenis Pekerjaan</div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Kode</th><th>Nama</th><th>Syarat Dokumen &amp; Permit Khusus</th></tr></thead>
                <tbody>
                    @forelse($workTypes as $wt)
                    <tr>
                        <td data-label="Kode" class="font-mono fw-semibold">{{ $wt->code }}</td>
                        <td data-label="Nama">{{ $wt->name }}</td>
                        <td data-label="Syarat">
                            @if($wt->requires_jsa)<span class="hsse-badge hsse-badge-info me-1">JSA</span>@endif
                            @if($wt->requires_hira)<span class="hsse-badge hsse-badge-info me-1">HIRA</span>@endif
                            @if($wt->requires_hot_work)<span class="hsse-badge hsse-badge-danger me-1">Hot Work</span>@endif
                            @if($wt->requires_confined_space)<span class="hsse-badge hsse-badge-warning me-1">Confined Space</span>@endif
                            @if($wt->requires_working_at_height)<span class="hsse-badge hsse-badge-warning me-1">WAH</span>@endif
                            @if($wt->requires_excavation)<span class="hsse-badge hsse-badge-neutral me-1">Excavation</span>@endif
                            @if($wt->requires_painting)<span class="hsse-badge hsse-badge-neutral me-1">Painting</span>@endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="p-0"><x-empty-state icon="bi-tags" title="Belum ada jenis pekerjaan" description="Tentukan jenis pekerjaan beserta syarat JSA, HIRA, dan permit khususnya." /></td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($workTypes->hasPages())<div class="hsse-card-body border-top">{{ $workTypes->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
