@extends('layouts.app')
@section('title', 'Buat Safety Activity')
@section('page_title', 'Buat Program Safety Activity')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'Safety Activity', 'url' => route('safety-activities.index')], ['label' => 'Buat Baru']]" />
@endsection

@section('content')
<div class="hsse-card">
    <div class="hsse-card-body">
        <form method="POST" action="{{ route('safety-activities.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6"><label class="form-label">Judul Kegiatan <span class="text-danger">*</span></label><input type="text" name="title" value="{{ old('title') }}" class="form-control" required></div>
            <div class="col-md-3">
                <label class="form-label">Jenis Kegiatan <span class="text-danger">*</span></label>
                <select name="activity_type" class="form-select" required>
                    <option value="toolbox_meeting" @selected(old('activity_type') === 'toolbox_meeting')>Toolbox Meeting</option><option value="safety_induction" @selected(old('activity_type') === 'safety_induction')>Safety Induction</option>
                    <option value="training" @selected(old('activity_type') === 'training')>Training</option><option value="safety_campaign" @selected(old('activity_type') === 'safety_campaign')>Safety Campaign</option>
                    <option value="drill" @selected(old('activity_type') === 'drill')>Emergency Drill</option><option value="other" @selected(old('activity_type') === 'other')>Lainnya</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">PIC <span class="text-danger">*</span></label>
                <select name="pic_user_id" class="form-select" required>@foreach($pics as $p)<option value="{{ $p->id }}" @selected(old('pic_user_id') == $p->id)>{{ $p->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Area</label>
                <select name="area_id" class="form-select"><option value="">-- Umum --</option>@foreach($areas as $a)<option value="{{ $a->id }}" @selected(old('area_id') == $a->id)>{{ $a->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-3"><label class="form-label">Lokasi Detail</label><input type="text" name="location_detail" value="{{ old('location_detail') }}" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Waktu Mulai <span class="text-danger">*</span></label><input type="datetime-local" name="scheduled_start" value="{{ old('scheduled_start', now()->format('Y-m-d\TH:i')) }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Waktu Selesai</label><input type="datetime-local" name="scheduled_end" value="{{ old('scheduled_end') }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Ringkasan Materi</label><textarea name="material_summary" class="form-control" rows="3">{{ old('material_summary') }}</textarea></div>
            <div class="col-md-6"><label class="form-label">Daftar Peserta (1 nama per baris)</label><textarea name="participants_text" class="form-control" rows="3" placeholder="Budi Santoso&#10;Siti Aminah">{{ old('participants_text') }}</textarea></div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Jadwal Kegiatan</button>
                <a href="{{ route('safety-activities.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
