@extends('layouts.app')
@section('title', 'Form Inspeksi')
@section('page_title', 'Pelaksanaan Inspeksi')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label small fw-semibold mb-0">Jenis Inspeksi:</label></div>
            <div class="col-md-4">
                <select name="inspection_type_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($types as $t)
                        <option value="{{ $t->id }}" @selected($selectedTypeId == $t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            @if($template)
            <div class="col-auto ms-auto small text-muted">Template: <strong>{{ $template->document_number }}</strong> ({{ $template->frequency }})</div>
            @endif
        </form>
    </div>
</div>

@if($template)
<form method="POST" action="{{ route('inspections.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="inspection_type_id" value="{{ $selectedTypeId }}">
    <input type="hidden" name="template_id" value="{{ $template->id }}">

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">Data Objek & Operator</div>
        <div class="card-body row g-3">
            <div class="col-md-3">
                <label class="form-label small">Aset / Alat</label>
                <select name="inspection_asset_id" class="form-select form-select-sm">
                    <option value="">-- Pilih Aset --</option>
                    @foreach($assets as $as)<option value="{{ $as->id }}">{{ $as->asset_code }} - {{ $as->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Area</label>
                <select name="area_id" class="form-select form-select-sm">
                    <option value="">-- Pilih Area --</option>
                    @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><label class="form-label small">Tanggal</label><input type="date" name="inspection_date" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required></div>
            <div class="col-md-2"><label class="form-label small">Operator</label><input type="text" name="operator_name" class="form-control form-control-sm"></div>
            <div class="col-md-2"><label class="form-label small">No. SIO</label><input type="text" name="sio_number" class="form-control form-control-sm"></div>
            <div class="col-md-2"><label class="form-label small">Exp. SIO</label><input type="date" name="sio_expiry_date" class="form-control form-control-sm"></div>
            <div class="col-md-2"><label class="form-label small">HM / KM</label><input type="text" name="hm_km" class="form-control form-control-sm"></div>
            <div class="col-md-4">
                <label class="form-label small">Hasil Keseluruhan</label>
                <select name="overall_result" class="form-select form-select-sm">
                    <option value="Layak">Layak</option>
                    <option value="Layak dengan Catatan">Layak dengan Catatan</option>
                    <option value="Tidak Layak">Tidak Layak</option>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label small">Foto Bukti</label><input type="file" name="photo" class="form-control form-control-sm"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">Checklist Pemeriksaan ({{ $template->document_number }})</div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0 small">
                <thead class="table-light"><tr><th>Kode</th><th>Item Pemeriksaan</th><th width="180">Hasil</th><th>Catatan</th></tr></thead>
                <tbody>
                    @foreach($template->items as $item)
                    @php $opts = $item->allowed_options ?: ['Sesuai', 'Tidak Sesuai', 'Tidak Berlaku']; @endphp
                    <tr>
                        <td class="fw-semibold">{{ $item->item_code }}</td>
                        <td>{{ $item->item_description }}</td>
                        <td>
                            <select name="results[{{ $item->id }}][result]" class="form-select form-select-sm">
                                @foreach($opts as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                            </select>
                        </td>
                        <td><input type="text" name="results[{{ $item->id }}][notes]" class="form-control form-control-sm"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header bg-white">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="create_finding" value="1" id="createFinding" onchange="document.getElementById('findingBox').classList.toggle('d-none', !this.checked)">
                <label class="form-check-label fw-semibold" for="createFinding">Terdapat Temuan & Buat Corrective Action</label>
            </div>
        </div>
        <div class="card-body d-none row g-2" id="findingBox">
            <div class="col-md-6"><label class="form-label small">Judul Temuan</label><input type="text" name="finding_title" class="form-control form-control-sm"></div>
            <div class="col-md-3">
                <label class="form-label small">Prioritas</label>
                <select name="finding_priority" class="form-select form-select-sm">
                    <option value="Low">Low</option><option value="Medium" selected>Medium</option><option value="High">High</option><option value="Critical">Critical</option>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label small">Tenggat CA</label><input type="date" name="ca_due_date" value="{{ now()->addDays(7)->toDateString() }}" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small">Deskripsi Temuan</label><textarea name="finding_description" class="form-control form-control-sm" rows="2"></textarea></div>
            <div class="col-md-4"><label class="form-label small">Tindakan Perbaikan (CA)</label><textarea name="ca_description" class="form-control form-control-sm" rows="2"></textarea></div>
            <div class="col-md-2">
                <label class="form-label small">PIC</label>
                <select name="ca_pic_user_id" class="form-select form-select-sm">
                    @foreach($pics as $pic)<option value="{{ $pic->id }}">{{ $pic->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="card-footer bg-white">
            <button class="btn btn-primary btn-sm">Simpan Hasil Inspeksi</button>
        </div>
    </div>
</form>
@endif
@endsection
