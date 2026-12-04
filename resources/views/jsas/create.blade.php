@extends('layouts.app')
@section('title', 'Buat JSA')
@section('page_title', 'Buat Job Safety Analysis (JSA)')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'JSA', 'url' => route('jsas.index')], ['label' => 'Buat Baru']]" />
@endsection

@section('content')
<form method="POST" action="{{ route('jsas.store') }}">
    @csrf
    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">1. Informasi Umum JSA</div>
        <div class="hsse-card-body row g-3">
            <div class="col-md-5"><label class="form-label">Judul Pekerjaan <span class="text-danger">*</span></label><input type="text" name="title" value="{{ old('title') }}" class="form-control" required></div>
            <div class="col-md-3">
                <label class="form-label">Referensi HIRA (Disetujui)</label>
                <select name="hira_id" class="form-select"><option value="">-- Opsional --</option>@foreach($hiras as $h)<option value="{{ $h->id }}">{{ $h->document_number }} - {{ $h->title }}</option>@endforeach</select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Jenis Pekerjaan</label>
                <select name="work_type_id" class="form-select"><option value="">-- Pilih --</option>@foreach($workTypes as $wt)<option value="{{ $wt->id }}">{{ $wt->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Area</label>
                <select name="area_id" class="form-select"><option value="">-- Pilih --</option>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select>
            </div>
        </div>
    </div>

    <div class="hsse-card">
        <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">2. Tahapan Pekerjaan, Bahaya &amp; Pengendalian</span>
            <button type="button" class="btn btn-outline-secondary" onclick="addJsaStep()"><i class="bi bi-plus-lg"></i> Tambah Tahapan</button>
        </div>
        <div class="hsse-card-body" id="jsaSteps">
            <div class="hsse-panel-subtle border mb-3">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Tahapan Pekerjaan <span class="text-danger">*</span></label><input type="text" name="steps[0][step_description]" class="form-control" required></div>
                    <div class="col-md-3"><label class="form-label">Potensi Bahaya <span class="text-danger">*</span></label><input type="text" name="steps[0][hazard_description]" class="form-control" required></div>
                    <div class="col-md-2">
                        <label class="form-label">Tingkat Risiko</label>
                        <select name="steps[0][risk_level]" class="form-select"><option value="Low">Low</option><option value="Medium" selected>Medium</option><option value="High">High</option><option value="Extreme">Extreme</option></select>
                    </div>
                    <div class="col-md-3"><label class="form-label">Tindakan Pengendalian <span class="text-danger">*</span></label><input type="text" name="steps[0][control_measure]" class="form-control" required></div>
                    <div class="col-md-3"><label class="form-label">PIC Pengendalian</label><input type="text" name="steps[0][responsible_person]" class="form-control"></div>
                </div>
            </div>
        </div>
        <div class="hsse-card-body border-top d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-outline-secondary">Simpan Draft</button>
            <button type="submit" name="submit_now" value="1" class="btn btn-primary">Ajukan JSA ke HSSE</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
let jsaIdx = 1;
function addJsaStep() {
    const c = document.getElementById('jsaSteps');
    const clone = c.firstElementChild.cloneNode(true);
    clone.querySelectorAll('input, select').forEach(el => {
        el.name = el.name.replace(/\[0\]/, '[' + jsaIdx + ']');
        if (el.tagName === 'INPUT') el.value = '';
    });
    c.appendChild(clone);
    jsaIdx++;
}
</script>
@endpush
