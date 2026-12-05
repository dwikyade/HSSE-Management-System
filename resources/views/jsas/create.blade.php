@extends('layouts.app')
@section('title', 'Buat JSA')
@section('page_title', 'Buat Job Safety Analysis (JSA)')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'JSA', 'url' => route('jsas.index')], ['label' => 'Buat Baru']]" />
@endsection

@section('content')
@php
    $rows = old('steps');
    if (empty($rows)) {
        $rows = [[
            'step_description' => '', 'hazard_description' => '', 'risk_level' => 'Medium',
            'control_measure' => '', 'responsible_person' => '',
        ]];
    }
@endphp
<form method="POST" action="{{ route('jsas.store') }}">
    @csrf
    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">1. Informasi Umum JSA</div>
        <div class="hsse-card-body row g-3">
            <div class="col-md-5"><label class="form-label">Judul Pekerjaan <span class="text-danger">*</span></label><input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-3">
                <label class="form-label">Referensi HIRA (Disetujui)</label>
                <select name="hira_id" class="form-select"><option value="">-- Opsional --</option>@foreach($hiras as $h)<option value="{{ $h->id }}" @selected(old('hira_id') == $h->id)>{{ $h->document_number }} - {{ $h->title }}</option>@endforeach</select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Jenis Pekerjaan</label>
                <select name="work_type_id" class="form-select"><option value="">-- Pilih --</option>@foreach($workTypes as $wt)<option value="{{ $wt->id }}" @selected(old('work_type_id') == $wt->id)>{{ $wt->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Area</label>
                <select name="area_id" class="form-select"><option value="">-- Pilih --</option>@foreach($areas as $a)<option value="{{ $a->id }}" @selected(old('area_id') == $a->id)>{{ $a->name }}</option>@endforeach</select>
            </div>
        </div>
    </div>

    <div class="hsse-card">
        <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">2. Tahapan Pekerjaan, Bahaya &amp; Pengendalian</span>
            <button type="button" class="btn btn-outline-secondary" onclick="addJsaStep()"><i class="bi bi-plus-lg"></i> Tambah Tahapan</button>
        </div>
        <div class="hsse-card-body" id="jsaSteps">
            @foreach($rows as $i => $row)
            <div class="hsse-panel-subtle border mb-3">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Tahapan Pekerjaan <span class="text-danger">*</span></label><input type="text" name="steps[{{ $i }}][step_description]" value="{{ old('steps.' . $i . '.step_description', $row['step_description'] ?? '') }}" class="form-control" required></div>
                    <div class="col-md-3"><label class="form-label">Potensi Bahaya <span class="text-danger">*</span></label><input type="text" name="steps[{{ $i }}][hazard_description]" value="{{ old('steps.' . $i . '.hazard_description', $row['hazard_description'] ?? '') }}" class="form-control" required></div>
                    <div class="col-md-2">
                        <label class="form-label">Tingkat Risiko</label>
                        <select name="steps[{{ $i }}][risk_level]" class="form-select">
                            <option value="Low" @selected(old('steps.' . $i . '.risk_level', $row['risk_level'] ?? '') === 'Low')>Low</option>
                            <option value="Medium" @selected(old('steps.' . $i . '.risk_level', $row['risk_level'] ?? 'Medium') === 'Medium')>Medium</option>
                            <option value="High" @selected(old('steps.' . $i . '.risk_level', $row['risk_level'] ?? '') === 'High')>High</option>
                            <option value="Extreme" @selected(old('steps.' . $i . '.risk_level', $row['risk_level'] ?? '') === 'Extreme')>Extreme</option>
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label">Tindakan Pengendalian <span class="text-danger">*</span></label><input type="text" name="steps[{{ $i }}][control_measure]" value="{{ old('steps.' . $i . '.control_measure', $row['control_measure'] ?? '') }}" class="form-control" required></div>
                    <div class="col-md-3"><label class="form-label">PIC Pengendalian</label><input type="text" name="steps[{{ $i }}][responsible_person]" value="{{ old('steps.' . $i . '.responsible_person', $row['responsible_person'] ?? '') }}" class="form-control"></div>
                </div>
            </div>
            @endforeach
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
let jsaIdx = {{ count($rows) }};
function addJsaStep() {
    const c = document.getElementById('jsaSteps');
    const clone = c.firstElementChild.cloneNode(true);
    clone.querySelectorAll('input, select').forEach(el => {
        el.name = el.name.replace(/\[\d+\]/, '[' + jsaIdx + ']');
        if (el.tagName === 'INPUT') el.value = '';
    });
    c.appendChild(clone);
    jsaIdx++;
}
</script>
@endpush
