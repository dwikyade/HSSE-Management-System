@extends('layouts.app')
@section('title', 'Form Inspeksi')
@section('page_title', 'Pelaksanaan Inspeksi')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'Inspeksi', 'url' => route('inspections.index')], ['label' => 'Pelaksanaan Baru']]" />
@endsection

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-auto"><label class="form-label mb-0" for="inspTypeSelect">Jenis Inspeksi:</label></div>
            <div class="col-md-4">
                <select name="inspection_type_id" id="inspTypeSelect" class="form-select" onchange="this.form.submit()">
                    @foreach($types as $t)
                        <option value="{{ $t->id }}" @selected($selectedTypeId == $t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            @if($template)
            <div class="col-md-auto ms-md-auto small text-muted">
                Template: <strong class="font-mono">{{ $template->document_number }}</strong> ({{ $template->frequency }})
            </div>
            @endif
        </form>
    </div>
</div>

@if($template)
<form method="POST" action="{{ route('inspections.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="inspection_type_id" value="{{ $selectedTypeId }}">
    <input type="hidden" name="template_id" value="{{ $template->id }}">

    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">1. Data Objek, Area &amp; Operator</div>
        <div class="hsse-card-body row g-3">
            <div class="col-md-3">
                <label class="form-label">Aset / Alat</label>
                <select name="inspection_asset_id" class="form-select"><option value="">-- Pilih Aset --</option>@foreach($assets as $as)<option value="{{ $as->id }}" @selected(old('inspection_asset_id') == $as->id)>{{ $as->asset_code }} - {{ $as->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Area</label>
                <select name="area_id" class="form-select"><option value="">-- Pilih Area --</option>@foreach($areas as $a)<option value="{{ $a->id }}" @selected(old('area_id') == $a->id)>{{ $a->name }}</option>@endforeach</select>
            </div>
            <div class="col-6 col-md-2"><label class="form-label">Tanggal</label><input type="date" name="inspection_date" value="{{ old('inspection_date', now()->toDateString()) }}" class="form-control" required></div>
            <div class="col-6 col-md-2"><label class="form-label">Operator</label><input type="text" name="operator_name" value="{{ old('operator_name') }}" class="form-control"></div>
            <div class="col-6 col-md-2"><label class="form-label">No. SIO</label><input type="text" name="sio_number" value="{{ old('sio_number') }}" class="form-control"></div>
            <div class="col-6 col-md-2"><label class="form-label">Exp. SIO</label><input type="date" name="sio_expiry_date" value="{{ old('sio_expiry_date') }}" class="form-control"></div>
            <div class="col-6 col-md-2"><label class="form-label">HM / KM</label><input type="text" name="hm_km" value="{{ old('hm_km') }}" class="form-control"></div>
            <div class="col-md-4">
                <label class="form-label">Hasil Keseluruhan</label>
                <select name="overall_result" class="form-select">
                    <option value="Layak" @selected(old('overall_result') === 'Layak')>Layak</option><option value="Layak dengan Catatan" @selected(old('overall_result') === 'Layak dengan Catatan')>Layak dengan Catatan</option><option value="Tidak Layak" @selected(old('overall_result') === 'Tidak Layak')>Tidak Layak</option>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Foto Bukti (Kamera/Galeri)</label><input type="file" name="photo" accept="image/*" capture="environment" class="form-control"></div>
        </div>
    </div>

    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">2. Checklist Pemeriksaan ({{ $template->document_number }})</div>
        <table class="table hsse-table hsse-table-stack mb-0">
            <thead><tr><th>Kode</th><th>Item Pemeriksaan</th><th width="200">Hasil</th><th>Catatan</th></tr></thead>
            <tbody>
                @foreach($template->items as $item)
                @php $opts = $item->allowed_options ?: ['Sesuai', 'Tidak Sesuai', 'Tidak Berlaku']; @endphp
                <tr>
                    <td data-label="Kode" class="font-mono fw-semibold">{{ $item->item_code }}</td>
                    <td data-label="Item">{{ $item->item_description }}</td>
                    <td data-label="Hasil">
                        <select name="results[{{ $item->id }}][result]" class="form-select">
                            @foreach($opts as $opt)<option value="{{ $opt }}" @selected(old('results.' . $item->id . '.result') === $opt)>{{ $opt }}</option>@endforeach
                        </select>
                    </td>
                    <td data-label="Catatan"><input type="text" name="results[{{ $item->id }}][notes]" value="{{ old('results.' . $item->id . '.notes') }}" class="form-control" placeholder="Catatan opsional"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="hsse-card">
        <div class="hsse-card-header">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="create_finding" value="1" id="createFinding" onchange="document.getElementById('findingBox').classList.toggle('d-none', !this.checked)">
                <label class="form-check-label fw-bold" for="createFinding">Terdapat Temuan &amp; Buat Corrective Action</label>
            </div>
        </div>
        <div class="hsse-card-body d-none row g-3" id="findingBox">
            <div class="col-md-6"><label class="form-label">Judul Temuan</label><input type="text" name="finding_title" value="{{ old('finding_title') }}" class="form-control"></div>
            <div class="col-md-3">
                <label class="form-label">Prioritas</label>
                <select name="finding_priority" class="form-select"><option value="Low" @selected(old('finding_priority') === 'Low')>Low</option><option value="Medium" @selected(old('finding_priority', 'Medium') === 'Medium')>Medium</option><option value="High" @selected(old('finding_priority') === 'High')>High</option><option value="Critical" @selected(old('finding_priority') === 'Critical')>Critical</option></select>
            </div>
            <div class="col-md-3"><label class="form-label">Tenggat CA</label><input type="date" name="ca_due_date" value="{{ old('ca_due_date', now()->addDays(7)->toDateString()) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Deskripsi Temuan</label><textarea name="finding_description" class="form-control" rows="2">{{ old('finding_description') }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Tindakan Perbaikan (CA)</label><textarea name="ca_description" class="form-control" rows="2">{{ old('ca_description') }}</textarea></div>
            <div class="col-md-2">
                <label class="form-label">PIC</label>
                <select name="ca_pic_user_id" class="form-select">@foreach($pics as $pic)<option value="{{ $pic->id }}">{{ $pic->name }}</option>@endforeach</select>
            </div>
        </div>
        <div class="hsse-card-body border-top">
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan inspeksi...">
                <i class="bi bi-check2-circle" aria-hidden="true"></i> Simpan Hasil Inspeksi
            </button>
        </div>
    </div>
</form>
@endif
@endsection
