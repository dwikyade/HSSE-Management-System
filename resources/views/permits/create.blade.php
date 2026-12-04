@extends('layouts.app')
@section('title', 'Ajukan Permit')
@section('page_title', 'Pengajuan Permit / Izin Kerja')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label small fw-semibold mb-0">Pilih Jenis Permit:</label></div>
            <div class="col-md-5">
                <select name="permit_type_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($permitTypes as $pt)
                        <option value="{{ $pt->id }}" @selected($selectedTypeId == $pt->id)>
                            {{ $pt->name }} ({{ $pt->category === 'general' ? 'Permit Umum' : 'Permit Khusus' }})
                        </option>
                    @endforeach
                </select>
            </div>
            @if($selectedTemplate)
            <div class="col-auto ms-auto small text-muted">
                Template: <strong>{{ $selectedTemplate->document_number }}</strong> (Rev. {{ $selectedTemplate->revision }})
            </div>
            @endif
        </form>
    </div>
</div>

<form method="POST" action="{{ route('permits.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="permit_type_id" value="{{ $selectedTypeId }}">
    <input type="hidden" name="template_id" value="{{ $selectedTemplate?->id }}">

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">1. Informasi Dasar & Lokasi Pekerjaan</div>
        <div class="card-body row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Judul Pekerjaan *</label><input type="text" name="work_title" value="{{ old('work_title') }}" class="form-control form-control-sm" required></div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Perusahaan / Vendor *</label>
                <select name="company_id" class="form-select form-select-sm" required>
                    @foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id') == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Referensi Proyek / Permit Induk</label>
                <select name="parent_permit_id" class="form-select form-select-sm">
                    <option value="">-- Tidak Ada / Permit Induk --</option>
                    @foreach($generalPermits as $gp)<option value="{{ $gp->id }}">{{ $gp->permit_number }} - {{ Str::limit($gp->work_title, 25) }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Area Kerja *</label>
                <select name="area_id" class="form-select form-select-sm" required>
                    @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label small">Lokasi Detail</label><input type="text" name="exact_location" value="{{ old('exact_location') }}" class="form-control form-control-sm" placeholder="Area tangki / lantai 2..."></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">PIC Vendor *</label><input type="text" name="vendor_pic_name" value="{{ old('vendor_pic_name', auth()->user()->name) }}" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><label class="form-label small">Pengawas Lapangan Vendor</label><input type="text" name="vendor_supervisor_name" value="{{ old('vendor_supervisor_name') }}" class="form-control form-control-sm"></div>
            <div class="col-md-3">
                <label class="form-label small">Job Owner</label>
                <select name="job_owner_id" class="form-select form-select-sm">
                    <option value="">-- Pilih Job Owner --</option>
                    @foreach($jobOwners as $jo)<option value="{{ $jo->id }}">{{ $jo->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label small">Departemen Pengguna</label><input type="text" name="user_department" value="{{ old('user_department') }}" class="form-control form-control-sm"></div>
            <div class="col-md-3">
                <label class="form-label small">Jenis Pekerjaan</label>
                <select name="work_type_id" class="form-select form-select-sm">
                    <option value="">-- Pilih --</option>
                    @foreach($workTypes as $wt)<option value="{{ $wt->id }}">{{ $wt->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label small">No. Proyek</label><input type="text" name="project_reference" value="{{ old('project_reference') }}" class="form-control form-control-sm"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Tanggal Mulai *</label><input type="date" name="start_date" value="{{ old('start_date', now()->addDay()->toDateString()) }}" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Tanggal Selesai *</label><input type="date" name="end_date" value="{{ old('end_date', now()->addDay()->toDateString()) }}" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><label class="form-label small">Jam Mulai</label><input type="time" name="start_time" value="{{ old('start_time', '08:00') }}" class="form-control form-control-sm"></div>
            <div class="col-md-3"><label class="form-label small">Jam Selesai</label><input type="time" name="end_time" value="{{ old('end_time', '17:00') }}" class="form-control form-control-sm"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Deskripsi Pekerjaan *</label><textarea name="work_description" class="form-control form-control-sm" rows="2" required>{{ old('work_description') }}</textarea></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">2. Referensi JSA, HIRA, Pekerja & Peralatan</div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">JSA (Disetujui)</label>
                <select name="jsa_id" class="form-select form-select-sm">
                    <option value="">-- Pilih JSA --</option>
                    @foreach($jsas as $j)<option value="{{ $j->id }}">{{ $j->document_number }} - {{ $j->title }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">HIRA (Disetujui)</label>
                <select name="hira_id" class="form-select form-select-sm">
                    <option value="">-- Pilih HIRA --</option>
                    @foreach($hiras as $h)<option value="{{ $h->id }}">{{ $h->document_number }} - {{ $h->title }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Daftar Tenaga Kerja (Multi-select)</label>
                <select name="worker_ids[]" class="form-select form-select-sm" multiple size="4">
                    @foreach($workers as $w)<option value="{{ $w->id }}">{{ $w->name }} ({{ $w->company->name ?? '-' }})</option>@endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Peralatan yang Digunakan</label>
                <select name="equipment_ids[]" class="form-select form-select-sm" multiple size="4">
                    @foreach($equipmentList as $eq)<option value="{{ $eq->id }}">{{ $eq->code }} - {{ $eq->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">APD & Fasilitas Keselamatan</label>
                <div class="d-flex flex-wrap gap-2 small">
                    @foreach(['Helm Safety', 'Safety Shoes', 'Kacamata Safety', 'Masker/Respirator', 'Sarung Tangan', 'Face Shield', 'Earplug/Earmuff', 'Full Body Harness', 'APAR', 'Rambu Keselamatan'] as $ppe)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ppe_facilities[]" value="{{ $ppe }}" id="ppe_{{ Str::slug($ppe) }}">
                        <label class="form-check-label" for="ppe_{{ Str::slug($ppe) }}">{{ $ppe }}</label>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label small">Lampiran Pendukung (PDF/JPG/PNG, max 5MB)</label>
                <input type="file" name="attachment" class="form-control form-control-sm">
            </div>
        </div>
    </div>

    @if($selectedTemplate && $selectedTemplate->sections->count())
    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">3. Informasi Khusus Template ({{ $selectedTemplate->document_number }})</div>
        <div class="card-body">
            @foreach($selectedTemplate->sections as $section)
                <h6 class="small fw-bold text-primary mb-2">{{ $section->title }}</h6>
                <div class="row g-2 mb-3">
                    @foreach($section->fields as $field)
                        <div class="col-md-4">
                            <label class="form-label small">{{ $field->label }}</label>
                            <input type="{{ $field->field_type === 'date' ? 'date' : 'text' }}" name="fields[{{ $field->field_key }}]" class="form-control form-control-sm" @required($field->is_required)>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($selectedTemplate && $selectedTemplate->checklistItems->count())
    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">4. Checklist Persyaratan Keselamatan ({{ $selectedTemplate->document_number }})</div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0 small">
                <thead class="table-light"><tr><th>Kode</th><th>Pertanyaan Keselamatan</th><th width="200">Jawaban</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @foreach($selectedTemplate->checklistItems as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->item_code }}</td>
                        <td>{{ $item->question_text }}</td>
                        <td>
                            <select name="checklist[{{ $item->id }}][answer]" class="form-select form-select-sm">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                                @if($item->allow_na)<option value="N/A">N/A</option>@endif
                            </select>
                        </td>
                        <td><input type="text" name="checklist[{{ $item->id }}][notes]" class="form-control form-control-sm"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="pic_declaration_accepted" value="1" id="picDecl">
                <label class="form-check-label small fw-semibold" for="picDecl">
                    Deklarasi PIC: Saya menyatakan seluruh pekerja telah mengikuti induksi K3LH, memahami lingkup pekerjaan, bahaya, pengendalian, dan siap bekerja aman serta membersihkan area setelah selesai.
                </label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm">Simpan Draft</button>
                <button type="submit" name="submit_now" value="1" class="btn btn-primary btn-sm">Ajukan Permit ke HSSE</button>
            </div>
        </div>
    </div>
</form>
@endsection
