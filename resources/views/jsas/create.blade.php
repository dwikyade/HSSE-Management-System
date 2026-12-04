@extends('layouts.app')
@section('title', 'Buat JSA')
@section('page_title', 'Buat Job Safety Analysis (JSA)')

@section('content')
<form method="POST" action="{{ route('jsas.store') }}">
    @csrf
    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">Informasi Umum JSA</div>
        <div class="card-body row g-3">
            <div class="col-md-5"><label class="form-label small fw-semibold">Judul Pekerjaan</label><input type="text" name="title" class="form-control form-control-sm" required></div>
            <div class="col-md-3">
                <label class="form-label small">Referensi HIRA (Disetujui)</label>
                <select name="hira_id" class="form-select form-select-sm">
                    <option value="">-- Opsional --</option>
                    @foreach($hiras as $h)<option value="{{ $h->id }}">{{ $h->document_number }} - {{ $h->title }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Jenis Pekerjaan</label>
                <select name="work_type_id" class="form-select form-select-sm">
                    <option value="">-- Pilih --</option>
                    @foreach($workTypes as $wt)<option value="{{ $wt->id }}">{{ $wt->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Area</label>
                <select name="area_id" class="form-select form-select-sm">
                    <option value="">-- Pilih --</option>
                    @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Tahapan Pekerjaan, Bahaya & Pengendalian</span>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addJsaStep()">+ Tambah Tahapan</button>
        </div>
        <div class="card-body" id="jsaSteps">
            <div class="border rounded p-3 mb-3 bg-light">
                <div class="row g-2">
                    <div class="col-md-4"><label class="form-label small">Tahapan Pekerjaan</label><input type="text" name="steps[0][step_description]" class="form-control form-control-sm" required></div>
                    <div class="col-md-3"><label class="form-label small">Potensi Bahaya</label><input type="text" name="steps[0][hazard_description]" class="form-control form-control-sm" required></div>
                    <div class="col-md-1">
                        <label class="form-label small">Risiko</label>
                        <select name="steps[0][risk_level]" class="form-select form-select-sm">
                            <option value="Low">Low</option><option value="Medium" selected>Medium</option><option value="High">High</option><option value="Extreme">Extreme</option>
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label small">Tindakan Pengendalian</label><input type="text" name="steps[0][control_measure]" class="form-control form-control-sm" required></div>
                    <div class="col-md-1"><label class="form-label small">PIC</label><input type="text" name="steps[0][responsible_person]" class="form-control form-control-sm"></div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            <button type="submit" class="btn btn-secondary btn-sm">Simpan Draft</button>
            <button type="submit" name="submit_now" value="1" class="btn btn-primary btn-sm">Simpan & Ajukan ke HSSE</button>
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
