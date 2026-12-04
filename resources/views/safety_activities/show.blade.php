@extends('layouts.app')
@section('title', $safetyActivity->activity_number)
@section('page_title', 'Detail Safety Activity')

@section('breadcrumbs')
    <x-breadcrumb :items="[['label' => 'Safety Activity', 'url' => route('safety-activities.index')], ['label' => $safetyActivity->activity_number]]" />
@endsection

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <div class="font-mono text-muted small mb-1">{{ $safetyActivity->activity_number }}</div>
            <h2 class="h5 fw-bold mb-2">{{ $safetyActivity->title }}</h2>
            <x-status-badge :status="$safetyActivity->status" />
            <div class="small text-muted mt-2">Jenis: {{ $safetyActivity->activity_type }} | Jadwal: {{ $safetyActivity->scheduled_start->format('d/m/Y H:i') }} | PIC: {{ $safetyActivity->pic->name }}</div>
        </div>
        <a href="{{ route('safety-activities.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Daftar Peserta &amp; Kehadiran</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('safety-activities.attendance', $safetyActivity) }}">
                    @csrf
                    <table class="table hsse-table hsse-table-stack mb-3">
                        <thead><tr><th>Nama Peserta</th><th width="200">Status Kehadiran</th></tr></thead>
                        <tbody>
                            @forelse($safetyActivity->participants as $p)
                            @php $curr = $p->attendance?->attendance_status ?? 'Hadir'; @endphp
                            <tr>
                                <td data-label="Peserta">{{ $p->participant_name }}</td>
                                <td data-label="Kehadiran">
                                    <select name="attendance[{{ $p->id }}]" class="form-select">
                                        <option value="Hadir" @selected($curr === 'Hadir')>Hadir</option>
                                        <option value="Tidak Hadir" @selected($curr === 'Tidak Hadir')>Tidak Hadir</option>
                                        <option value="Izin" @selected($curr === 'Izin')>Izin</option>
                                    </select>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-muted text-center py-3">Tidak ada peserta terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex flex-wrap gap-2">
                        <select name="status" class="form-select w-auto">
                            @foreach(['Draft','Terjadwal','Berlangsung','Selesai','Dibatalkan'] as $st)<option value="{{ $st }}" @selected($safetyActivity->status === $st)>{{ $st }}</option>@endforeach
                        </select>
                        <button type="submit" class="btn btn-primary">Simpan Kehadiran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5 d-flex flex-column gap-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Dokumentasi &amp; Materi</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('safety-activities.documents', $safetyActivity) }}" enctype="multipart/form-data" class="d-flex flex-column gap-2 mb-3">
                    @csrf
                    <select name="document_type" class="form-select">
                        <option value="dokumentasi">Dokumentasi Foto</option><option value="materi">Materi</option><option value="daftar_hadir">Daftar Hadir</option>
                    </select>
                    <input type="file" name="file" class="form-control" required>
                    <button type="submit" class="btn btn-outline-secondary">Unggah Dokumen</button>
                </form>
                <ul class="list-group list-group-flush small">
                    @foreach($safetyActivity->documents as $doc)
                    <li class="list-group-item px-0"><span class="hsse-badge hsse-badge-neutral me-1">{{ $doc->document_type }}</span> <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank">{{ $doc->file_name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Evaluasi Kegiatan</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('safety-activities.evaluations', $safetyActivity) }}" class="d-flex flex-column gap-3 mb-3">
                    @csrf
                    <div><label class="form-label">Rating Pelaksanaan (1–5)</label><input type="number" min="1" max="5" name="rating" value="5" class="form-control tabular-nums" required></div>
                    <div><label class="form-label">Ringkasan Evaluasi</label><textarea name="summary" class="form-control" rows="2" required></textarea></div>
                    <button type="submit" class="btn btn-primary">Simpan Evaluasi &amp; Selesaikan</button>
                </form>
                @foreach($safetyActivity->evaluations as $ev)
                    <div class="border-top pt-2 small"><strong>Rating {{ $ev->rating }}/5</strong> oleh {{ $ev->evaluator->name }}: {{ $ev->summary }}</div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
