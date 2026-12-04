@extends('layouts.app')
@section('title', 'Buat HIRA')
@section('page_title', 'Buat Dokumen HIRA Baru')

@section('content')
<form method="POST" action="{{ route('hiras.store') }}">
    @csrf
    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">Informasi Umum HIRA</div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Judul / Aktivitas Pekerjaan</label>
                <input type="text" name="title" class="form-control form-control-sm" required>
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
            <div class="col-md-2">
                <label class="form-label small">Perusahaan</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">-- Pilih --</option>
                    @foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Identifikasi Bahaya, Penilaian Risiko Awal & Residual</span>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addHiraRow()">+ Tambah Baris</button>
        </div>
        <div class="card-body" id="hiraRows">
            <div class="border rounded p-3 mb-3 hira-row bg-light">
                <div class="row g-2">
                    <div class="col-md-4"><label class="form-label small">Aktivitas</label><input type="text" name="items[0][activity]" class="form-control form-control-sm" required></div>
                    <div class="col-md-4"><label class="form-label small">Bahaya (Hazard)</label><input type="text" name="items[0][hazard]" class="form-control form-control-sm" required></div>
                    <div class="col-md-4"><label class="form-label small">Dampak / Konsekuensi</label><input type="text" name="items[0][impact]" class="form-control form-control-sm" required></div>
                    <div class="col-md-2"><label class="form-label small">L Awal (1-5)</label><input type="number" min="1" max="5" name="items[0][initial_likelihood]" value="3" class="form-control form-control-sm" required></div>
                    <div class="col-md-2"><label class="form-label small">S Awal (1-5)</label><input type="number" min="1" max="5" name="items[0][initial_severity]" value="3" class="form-control form-control-sm" required></div>
                    <div class="col-md-2">
                        <label class="form-label small">Hirarki Kontrol</label>
                        <select name="items[0][control_type]" class="form-select form-select-sm">
                            <option value="eliminasi">Eliminasi</option>
                            <option value="substitusi">Substitusi</option>
                            <option value="rekayasa">Rekayasa Teknik</option>
                            <option value="administrasi" selected>Administrasi</option>
                            <option value="apd">APD</option>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label small">Tindakan Pengendalian</label><input type="text" name="items[0][control_description]" class="form-control form-control-sm" required></div>
                    <div class="col-md-2"><label class="form-label small">PIC</label><input type="text" name="items[0][control_pic]" class="form-control form-control-sm"></div>
                    <div class="col-md-2"><label class="form-label small">L Residual (1-5)</label><input type="number" min="1" max="5" name="items[0][residual_likelihood]" value="1" class="form-control form-control-sm" required></div>
                    <div class="col-md-2"><label class="form-label small">S Residual (1-5)</label><input type="number" min="1" max="5" name="items[0][residual_severity]" value="2" class="form-control form-control-sm" required></div>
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
