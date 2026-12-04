@extends('layouts.app')
@section('title', 'Buat HIRA')
@section('page_title', 'Buat Dokumen HIRA Baru')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'HIRA', 'url' => route('hiras.index')], ['label' => 'Buat Baru']]" />
@endsection

@section('content')
<form method="POST" action="{{ route('hiras.store') }}">
    @csrf
    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">1. Informasi Umum HIRA</div>
        <div class="hsse-card-body row g-3">
            <div class="col-md-6"><label class="form-label">Judul / Aktivitas Pekerjaan <span class="text-danger">*</span></label><input type="text" name="title" value="{{ old('title') }}" class="form-control" required></div>
            <div class="col-md-2">
                <label class="form-label">Jenis Pekerjaan</label>
                <select name="work_type_id" class="form-select"><option value="">-- Pilih --</option>@foreach($workTypes as $wt)<option value="{{ $wt->id }}">{{ $wt->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Area</label>
                <select name="area_id" class="form-select"><option value="">-- Pilih --</option>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Perusahaan</label>
                <select name="company_id" class="form-select"><option value="">-- Pilih --</option>@foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
            </div>
        </div>
    </div>

    <div class="hsse-card">
        <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">2. Identifikasi Bahaya, Penilaian Risiko Awal &amp; Residual</span>
            <button type="button" class="btn btn-outline-secondary" onclick="addHiraRow()"><i class="bi bi-plus-lg"></i> Tambah Baris</button>
        </div>
        <div class="hsse-card-body" id="hiraRows">
            <div class="hsse-panel-subtle border mb-3 hira-row">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Aktivitas <span class="text-danger">*</span></label><input type="text" name="items[0][activity]" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Bahaya (Hazard) <span class="text-danger">*</span></label><input type="text" name="items[0][hazard]" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Dampak / Konsekuensi <span class="text-danger">*</span></label><input type="text" name="items[0][impact]" class="form-control" required></div>
                    <div class="col-6 col-md-2"><label class="form-label">L Awal (1–5)</label><input type="number" min="1" max="5" name="items[0][initial_likelihood]" value="3" class="form-control tabular-nums" required></div>
                    <div class="col-6 col-md-2"><label class="form-label">S Awal (1–5)</label><input type="number" min="1" max="5" name="items[0][initial_severity]" value="3" class="form-control tabular-nums" required></div>
                    <div class="col-md-2">
                        <label class="form-label">Hirarki Kontrol</label>
                        <select name="items[0][control_type]" class="form-select">
                            <option value="eliminasi">Eliminasi</option><option value="substitusi">Substitusi</option>
                            <option value="rekayasa">Rekayasa Teknik</option><option value="administrasi" selected>Administrasi</option><option value="apd">APD</option>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Tindakan Pengendalian <span class="text-danger">*</span></label><input type="text" name="items[0][control_description]" class="form-control" required></div>
                    <div class="col-md-2"><label class="form-label">PIC</label><input type="text" name="items[0][control_pic]" class="form-control"></div>
                    <div class="col-6 col-md-2"><label class="form-label">L Residual (1–5)</label><input type="number" min="1" max="5" name="items[0][residual_likelihood]" value="1" class="form-control tabular-nums" required></div>
                    <div class="col-6 col-md-2"><label class="form-label">S Residual (1–5)</label><input type="number" min="1" max="5" name="items[0][residual_severity]" value="2" class="form-control tabular-nums" required></div>
                </div>
            </div>
        </div>
        <div class="hsse-card-body border-top d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-outline-secondary">Simpan Draft</button>
            <button type="submit" name="submit_now" value="1" class="btn btn-primary">Ajukan HIRA ke HSSE</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
let hiraIdx = 1;
function addHiraRow() {
    const container = document.getElementById('hiraRows');
    const clone = container.firstElementChild.cloneNode(true);
    clone.querySelectorAll('input, select').forEach(el => {
        el.name = el.name.replace(/\[0\]/, '[' + hiraIdx + ']');
        if (el.tagName === 'INPUT' && el.type === 'text') el.value = '';
    });
    container.appendChild(clone);
    hiraIdx++;
}
</script>
@endpush
