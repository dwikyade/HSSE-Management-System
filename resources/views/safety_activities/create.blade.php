@extends('layouts.app')
@section('title', 'Buat Safety Activity')
@section('page_title', 'Buat Program Safety Activity')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('safety-activities.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6"><label class="form-label small fw-semibold">Judul Kegiatan</label><input type="text" name="title" class="form-control form-control-sm" required></div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis Kegiatan</label>
                <select name="activity_type" class="form-select form-select-sm" required>
                    <option value="toolbox_meeting">Toolbox Meeting</option>
                    <option value="safety_induction">Safety Induction</option>
                    <option value="training">Training</option>
                    <option value="safety_campaign">Safety Campaign</option>
                    <option value="drill">Emergency Drill</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">PIC</label>
                <select name="pic_user_id" class="form-select form-select-sm" required>
                    @foreach($pics as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Area</label>
                <select name="area_id" class="form-select form-select-sm">
                    <option value="">-- Umum --</option>
                    @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label small">Lokasi Detail</label><input type="text" name="location_detail" class="form-control form-control-sm"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Waktu Mulai</label><input type="datetime-local" name="scheduled_start" value="{{ now()->format('Y-m-d\TH:i') }}" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><label class="form-label small">Waktu Selesai</label><input type="datetime-local" name="scheduled_end" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small">Ringkasan Materi</label><textarea name="material_summary" class="form-control form-control-sm" rows="3"></textarea></div>
            <div class="col-md-6"><label class="form-label small">Daftar Peserta (1 nama per baris)</label><textarea name="participants_text" class="form-control form-control-sm" rows="3" placeholder="Budi Santoso&#10;Siti Aminah"></textarea></div>
            <div class="col-12"><button class="btn btn-primary btn-sm">Simpan Kegiatan</button></div>
        </form>
    </div>
</div>
@endsection
