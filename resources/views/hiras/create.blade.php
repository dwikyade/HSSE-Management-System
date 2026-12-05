@extends('layouts.app')
@section('title', 'Buat HIRA')
@section('page_title', 'Buat Dokumen HIRA Baru')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'HIRA', 'url' => route('hiras.index')], ['label' => 'Buat Baru']]" />
@endsection

@section('content')
@php
    $rows = old('items');
    if (empty($rows)) {
        $rows = [[
            'activity' => '', 'hazard' => '', 'impact' => '',
            'initial_likelihood' => 3, 'initial_severity' => 3,
            'control_type' => 'administrasi', 'control_description' => '', 'control_pic' => '',
            'residual_likelihood' => 1, 'residual_severity' => 2,
        ]];
    }
@endphp
<form method="POST" action="{{ route('hiras.store') }}">
    @csrf
    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">1. Informasi Umum HIRA</div>
        <div class="hsse-card-body row g-3">
            <div class="col-md-6"><label class="form-label">Judul / Aktivitas Pekerjaan <span class="text-danger">*</span></label><input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-2">
                <label class="form-label">Jenis Pekerjaan</label>
                <select name="work_type_id" class="form-select"><option value="">-- Pilih --</option>@foreach($workTypes as $wt)<option value="{{ $wt->id }}" @selected(old('work_type_id') == $wt->id)>{{ $wt->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Area</label>
                <select name="area_id" class="form-select"><option value="">-- Pilih --</option>@foreach($areas as $a)<option value="{{ $a->id }}" @selected(old('area_id') == $a->id)>{{ $a->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Perusahaan</label>
                <select name="company_id" class="form-select"><option value="">-- Pilih --</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id') == $c->id)>{{ $c->name }}</option>@endforeach</select>
            </div>
        </div>
    </div>

    <div class="hsse-card">
        <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">2. Identifikasi Bahaya, Penilaian Risiko Awal &amp; Residual</span>
            <button type="button" class="btn btn-outline-secondary" onclick="addHiraRow()"><i class="bi bi-plus-lg"></i> Tambah Baris</button>
        </div>
        <div class="hsse-card-body" id="hiraRows">
            @foreach($rows as $i => $row)
            <div class="hsse-panel-subtle border mb-3 hira-row">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Aktivitas <span class="text-danger">*</span></label><input type="text" name="items[{{ $i }}][activity]" value="{{ old('items.' . $i . '.activity', $row['activity'] ?? '') }}" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Bahaya (Hazard) <span class="text-danger">*</span></label><input type="text" name="items[{{ $i }}][hazard]" value="{{ old('items.' . $i . '.hazard', $row['hazard'] ?? '') }}" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Dampak / Konsekuensi <span class="text-danger">*</span></label><input type="text" name="items[{{ $i }}][impact]" value="{{ old('items.' . $i . '.impact', $row['impact'] ?? '') }}" class="form-control" required></div>
                    <div class="col-6 col-md-2"><label class="form-label">L Awal (1–5)</label><input type="number" min="1" max="5" name="items[{{ $i }}][initial_likelihood]" value="{{ old('items.' . $i . '.initial_likelihood', $row['initial_likelihood'] ?? 3) }}" class="form-control tabular-nums" required></div>
                    <div class="col-6 col-md-2"><label class="form-label">S Awal (1–5)</label><input type="number" min="1" max="5" name="items[{{ $i }}][initial_severity]" value="{{ old('items.' . $i . '.initial_severity', $row['initial_severity'] ?? 3) }}" class="form-control tabular-nums" required></div>
                    <div class="col-md-2">
                        <label class="form-label">Hirarki Kontrol</label>
                        <select name="items[{{ $i }}][control_type]" class="form-select">
                            <option value="eliminasi" @selected(old('items.' . $i . '.control_type', $row['control_type'] ?? '') === 'eliminasi')>Eliminasi</option>
                            <option value="substitusi" @selected(old('items.' . $i . '.control_type', $row['control_type'] ?? '') === 'substitusi')>Substitusi</option>
                            <option value="rekayasa" @selected(old('items.' . $i . '.control_type', $row['control_type'] ?? '') === 'rekayasa')>Rekayasa Teknik</option>
                            <option value="administrasi" @selected(old('items.' . $i . '.control_type', $row['control_type'] ?? 'administrasi') === 'administrasi')>Administrasi</option>
                            <option value="apd" @selected(old('items.' . $i . '.control_type', $row['control_type'] ?? '') === 'apd')>APD</option>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Tindakan Pengendalian <span class="text-danger">*</span></label><input type="text" name="items[{{ $i }}][control_description]" value="{{ old('items.' . $i . '.control_description', $row['control_description'] ?? '') }}" class="form-control" required></div>
                    <div class="col-md-2"><label class="form-label">PIC</label><input type="text" name="items[{{ $i }}][control_pic]" value="{{ old('items.' . $i . '.control_pic', $row['control_pic'] ?? '') }}" class="form-control"></div>
                    <div class="col-6 col-md-2"><label class="form-label">L Residual (1–5)</label><input type="number" min="1" max="5" name="items[{{ $i }}][residual_likelihood]" value="{{ old('items.' . $i . '.residual_likelihood', $row['residual_likelihood'] ?? 1) }}" class="form-control tabular-nums" required></div>
                    <div class="col-6 col-md-2"><label class="form-label">S Residual (1–5)</label><input type="number" min="1" max="5" name="items[{{ $i }}][residual_severity]" value="{{ old('items.' . $i . '.residual_severity', $row['residual_severity'] ?? 2) }}" class="form-control tabular-nums" required></div>
                </div>
            </div>
            @endforeach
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
let hiraIdx = {{ count($rows) }};
function addHiraRow() {
    const container = document.getElementById('hiraRows');
    const clone = container.firstElementChild.cloneNode(true);
    clone.querySelectorAll('input, select').forEach(el => {
        el.name = el.name.replace(/\[\d+\]/, '[' + hiraIdx + ']');
        if (el.tagName === 'INPUT' && el.type === 'text') el.value = '';
    });
    container.appendChild(clone);
    hiraIdx++;
}
</script>
@endpush
