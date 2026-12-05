@extends('layouts.app')
@section('title', 'Ajukan Permit')
@section('page_title', 'Pengajuan Permit / Izin Kerja')

@section('breadcrumbs')
    <x-breadcrumb :items="[
        ['label' => 'Permit / Izin Kerja', 'url' => route('permits.index')],
        ['label' => 'Pengajuan Baru'],
    ]" />
@endsection

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-auto"><label class="form-label mb-0" for="permitTypeSelect">Jenis Izin Kerja:</label></div>
            <div class="col-md-5">
                <select name="permit_type_id" id="permitTypeSelect" class="form-select" onchange="this.form.submit()">
                    @foreach($permitTypes as $pt)
                        <option value="{{ $pt->id }}" @selected($selectedTypeId == $pt->id)>
                            {{ $pt->name }} ({{ $pt->category === 'general' ? 'Permit Umum' : 'Permit Khusus' }})
                        </option>
                    @endforeach
                </select>
            </div>
            @if($selectedTemplate)
            <div class="col-md-auto ms-md-auto small text-muted">
                Template Terkendali: <strong class="font-mono">{{ $selectedTemplate->document_number }}</strong> (Rev. {{ $selectedTemplate->revision }})
            </div>
            @endif
        </form>
    </div>
</div>

<form method="POST" action="{{ route('permits.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="permit_type_id" value="{{ $selectedTypeId }}">
    <input type="hidden" name="template_id" value="{{ $selectedTemplate?->id }}">

    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">1. Informasi Dasar &amp; Lokasi Pekerjaan</div>
        <div class="hsse-card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">Judul Pekerjaan <span class="text-danger">*</span></label>
                <input type="text" name="work_title" value="{{ old('work_title') }}" class="form-control @error('work_title') is-invalid @enderror" required>
                @error('work_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Perusahaan / Vendor <span class="text-danger">*</span></label>
                <select name="company_id" class="form-select @error('company_id') is-invalid @enderror" required>
                    @foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id') == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
                @error('company_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Tautan Permit Induk (Opsional)</label>
                <select name="parent_permit_id" class="form-select">
                    <option value="">-- Tidak Ada --</option>
                    @foreach($generalPermits as $gp)<option value="{{ $gp->id }}" @selected(old('parent_permit_id') == $gp->id)>{{ $gp->permit_number }} - {{ Str::limit($gp->work_title, 25) }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Area Kerja <span class="text-danger">*</span></label>
                <select name="area_id" class="form-select @error('area_id') is-invalid @enderror" required>
                    @foreach($areas as $a)<option value="{{ $a->id }}" @selected(old('area_id') == $a->id)>{{ $a->name }}</option>@endforeach
                </select>
                @error('area_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3"><label class="form-label">Lokasi Detail</label><input type="text" name="exact_location" value="{{ old('exact_location') }}" class="form-control" placeholder="Misal: Tangki T-01"></div>
            <div class="col-md-3"><label class="form-label">PIC Vendor <span class="text-danger">*</span></label><input type="text" name="vendor_pic_name" value="{{ old('vendor_pic_name', auth()->user()->name) }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Pengawas Lapangan Vendor</label><input type="text" name="vendor_supervisor_name" value="{{ old('vendor_supervisor_name') }}" class="form-control"></div>
            <div class="col-md-3">
                <label class="form-label">Job Owner</label>
                <select name="job_owner_id" class="form-select">
                    <option value="">-- Pilih Job Owner --</option>
                    @foreach($jobOwners as $jo)<option value="{{ $jo->id }}" @selected(old('job_owner_id') == $jo->id)>{{ $jo->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">Departemen Pengguna</label><input type="text" name="user_department" value="{{ old('user_department') }}" class="form-control"></div>
            <div class="col-md-3">
                <label class="form-label">Jenis Pekerjaan</label>
                <select name="work_type_id" class="form-select">
                    <option value="">-- Pilih --</option>
                    @foreach($workTypes as $wt)<option value="{{ $wt->id }}" @selected(old('work_type_id') == $wt->id)>{{ $wt->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">No. Proyek</label><input type="text" name="project_reference" value="{{ old('project_reference') }}" class="form-control"></div>
            <div class="col-6 col-md-3"><label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label><input type="date" name="start_date" value="{{ old('start_date', now()->addDay()->toDateString()) }}" class="form-control" required></div>
            <div class="col-6 col-md-3"><label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label><input type="date" name="end_date" value="{{ old('end_date', now()->addDay()->toDateString()) }}" class="form-control" required></div>
            <div class="col-6 col-md-3"><label class="form-label">Jam Mulai</label><input type="time" name="start_time" value="{{ old('start_time', '08:00') }}" class="form-control"></div>
            <div class="col-6 col-md-3"><label class="form-label">Jam Selesai</label><input type="time" name="end_time" value="{{ old('end_time', '17:00') }}" class="form-control"></div>
            <div class="col-12">
                <label class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                <textarea name="work_description" class="form-control @error('work_description') is-invalid @enderror" rows="3" required>{{ old('work_description') }}</textarea>
                @error('work_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">2. Referensi JSA, HIRA, Tenaga Kerja &amp; APD</div>
        <div class="hsse-card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">JSA (Status Disetujui)</label>
                <select name="jsa_id" class="form-select @error('jsa_id') is-invalid @enderror">
                    <option value="">-- Pilih JSA --</option>
                    @foreach($jsas as $j)<option value="{{ $j->id }}" @selected(old('jsa_id') == $j->id)>{{ $j->document_number }} - {{ $j->title }}</option>@endforeach
                </select>
                @error('jsa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">HIRA (Status Disetujui)</label>
                <select name="hira_id" class="form-select @error('hira_id') is-invalid @enderror">
                    <option value="">-- Pilih HIRA --</option>
                    @foreach($hiras as $h)<option value="{{ $h->id }}" @selected(old('hira_id') == $h->id)>{{ $h->document_number }} - {{ $h->title }}</option>@endforeach
                </select>
                @error('hira_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Daftar Tenaga Kerja (Tahan Ctrl untuk pilih beberapa)</label>
                <select name="worker_ids[]" class="form-select" multiple size="4" style="min-height: 120px;" aria-describedby="workerHelp">
                    @foreach($workers as $w)<option value="{{ $w->id }}" @selected(in_array($w->id, old('worker_ids', [])))>{{ $w->name }} ({{ $w->company->name ?? '-' }})</option>@endforeach
                </select>
                <div class="form-text" id="workerHelp">Tahan Ctrl (Windows) atau Command (Mac) untuk memilih beberapa pekerja.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Peralatan yang Digunakan</label>
                <select name="equipment_ids[]" class="form-select" multiple size="4" style="min-height: 120px;" aria-describedby="equipmentHelp">
                    @foreach($equipmentList as $eq)<option value="{{ $eq->id }}" @selected(in_array($eq->id, old('equipment_ids', [])))>{{ $eq->code }} - {{ $eq->name }}</option>@endforeach
                </select>
                <div class="form-text" id="equipmentHelp">Tahan Ctrl (Windows) atau Command (Mac) untuk memilih beberapa peralatan.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">APD &amp; Fasilitas Keselamatan</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach(['Helm Safety', 'Safety Shoes', 'Kacamata Safety', 'Masker/Respirator', 'Sarung Tangan', 'Face Shield', 'Earplug/Earmuff', 'Full Body Harness', 'APAR', 'Rambu Keselamatan'] as $ppe)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ppe_facilities[]" value="{{ $ppe }}" id="ppe_{{ Str::slug($ppe) }}" @checked(in_array($ppe, old('ppe_facilities', [])))>
                        <label class="form-check-label" for="ppe_{{ Str::slug($ppe) }}">{{ $ppe }}</label>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lampiran Pendukung (PDF/JPG/PNG, maks. 5 MB)</label>
                <input type="file" name="attachment" class="form-control">
            </div>
        </div>
    </div>

    @if($selectedTemplate && $selectedTemplate->sections->count())
    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">3. Informasi Khusus Template ({{ $selectedTemplate->document_number }})</div>
        <div class="hsse-card-body">
            @foreach($selectedTemplate->sections as $section)
                <h6 class="fw-bold text-primary mb-3">{{ $section->title }}</h6>
                <div class="row g-3 mb-3">
                    @foreach($section->fields as $field)
                        <div class="col-md-4">
                            <label class="form-label">{{ $field->label }} @if($field->is_required)<span class="text-danger">*</span>@endif</label>
                            <input type="{{ $field->field_type === 'date' ? 'date' : 'text' }}" name="fields[{{ $field->field_key }}]" value="{{ old('fields.' . $field->field_key) }}" class="form-control @error('fields.' . $field->field_key) is-invalid @enderror" @required($field->is_required)>
                            @error('fields.' . $field->field_key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($selectedTemplate && $selectedTemplate->checklistItems->count())
    <div class="hsse-card mb-4">
        <div class="hsse-card-header fw-bold">4. Checklist Persyaratan Keselamatan ({{ $selectedTemplate->document_number }})</div>
        <table class="table hsse-table hsse-table-stack mb-0">
            <thead><tr><th>Kode</th><th>Pertanyaan Keselamatan</th><th width="180">Jawaban</th><th>Keterangan</th></tr></thead>
            <tbody>
                @foreach($selectedTemplate->checklistItems as $item)
                <tr>
                    <td data-label="Kode" class="font-mono fw-semibold">{{ $item->item_code }}</td>
                    <td data-label="Pertanyaan">{{ $item->question_text }}</td>
                    <td data-label="Jawaban">
                        <select name="checklist[{{ $item->id }}][answer]" class="form-select">
                            <option value="Yes" @selected(old('checklist.' . $item->id . '.answer', 'Yes') === 'Yes')>Yes (Ya)</option>
                            <option value="No" @selected(old('checklist.' . $item->id . '.answer') === 'No')>No (Tidak)</option>
                            @if($item->allow_na)<option value="N/A" @selected(old('checklist.' . $item->id . '.answer') === 'N/A')>N/A</option>@endif
                        </select>
                    </td>
                    <td data-label="Keterangan"><input type="text" name="checklist[{{ $item->id }}][notes]" value="{{ old('checklist.' . $item->id . '.notes') }}" class="form-control" placeholder="Catatan opsional"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="hsse-card">
        <div class="hsse-card-body">
            <div class="form-check mb-4">
                <input class="form-check-input @error('pic_declaration_accepted') is-invalid @enderror" type="checkbox" name="pic_declaration_accepted" value="1" id="picDecl" @checked(old('pic_declaration_accepted'))>
                <label class="form-check-label fw-semibold" for="picDecl">
                    Deklarasi PIC: Saya menyatakan seluruh pekerja telah mengikuti induksi K3LH, memahami lingkup pekerjaan, bahaya, pengendalian, dan siap bekerja aman serta membersihkan area setelah selesai.
                </label>
                @error('pic_declaration_accepted')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-outline-secondary">Simpan sebagai Draft</button>
                <button type="submit" name="submit_now" value="1" class="btn btn-primary" data-loading-text="Mengajukan izin kerja...">
                    <i class="bi bi-send-fill" aria-hidden="true"></i> Ajukan Izin Kerja ke HSSE
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
