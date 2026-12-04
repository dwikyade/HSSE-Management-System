@extends('layouts.app')
@section('title', $safetyActivity->activity_number)
@section('page_title', 'Detail Kegiatan: ' . $safetyActivity->activity_number)

@section('content')
<div class="card mb-3">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">{{ $safetyActivity->title }}</h5>
            <div class="small text-muted">Jenis: {{ $safetyActivity->activity_type }} | Jadwal: {{ $safetyActivity->scheduled_start->format('d/m/Y H:i') }} | PIC: {{ $safetyActivity->pic->name }}</div>
        </div>
        <span class="badge fs-6 bg-info">{{ $safetyActivity->status }}</span>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Daftar Peserta & Kehadiran</div>
            <div class="card-body">
                <form method="POST" action="{{ route('safety-activities.attendance', $safetyActivity) }}">
                    @csrf
                    <table class="table table-sm mb-3 small">
                        <thead><tr><th>Nama Peserta</th><th>Status Kehadiran</th></tr></thead>
                        <tbody>
                            @forelse($safetyActivity->participants as $p)
                            @php $curr = $p->attendance?->attendance_status ?? 'Hadir'; @endphp
                            <tr>
                                <td>{{ $p->participant_name }}</td>
                                <td>
                                    <select name="attendance[{{ $p->id }}]" class="form-select form-select-sm">
                                        <option value="Hadir" @selected($curr === 'Hadir')>Hadir</option>
                                        <option value="Tidak Hadir" @selected($curr === 'Tidak Hadir')>Tidak Hadir</option>
                                        <option value="Izin" @selected($curr === 'Izin')>Izin</option>
                                    </select>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-muted">Tidak ada peserta terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex gap-2">
                        <select name="status" class="form-select form-select-sm w-auto">
                            @foreach(['Draft','Terjadwal','Berlangsung','Selesai','Dibatalkan'] as $st)
                                <option value="{{ $st }}" @selected($safetyActivity->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary btn-sm">Simpan Kehadiran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Dokumentasi & Materi</div>
            <div class="card-body">
                <form method="POST" action="{{ route('safety-activities.documents', $safetyActivity) }}" enctype="multipart/form-data" class="row g-2 mb-3">
                    @csrf
                    <div class="col-5">
                        <select name="document_type" class="form-select form-select-sm">
                            <option value="dokumentasi">Dokumentasi</option>
                            <option value="materi">Materi</option>
                            <option value="daftar_hadir">Daftar Hadir</option>
                        </select>
                    </div>
                    <div class="col-7"><input type="file" name="file" class="form-control form-control-sm" required></div>
                    <div class="col-12"><button class="btn btn-outline-primary btn-sm w-100">Unggah File</button></div>
                </form>
                <ul class="list-group list-group-flush small">
                    @foreach($safetyActivity->documents as $doc)
                    <li class="list-group-item px-0"><span class="badge bg-secondary">{{ $doc->document_type }}</span> <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank">{{ $doc->file_name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-white fw-semibold">Evaluasi Kegiatan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('safety-activities.evaluations', $safetyActivity) }}" class="mb-3">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Rating (1-5)</label><input type="number" min="1" max="5" name="rating" value="5" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Ringkasan Evaluasi</label><textarea name="summary" class="form-control form-control-sm" rows="2" required></textarea></div>
                    <button class="btn btn-success btn-sm w-100">Simpan Evaluasi & Selesaikan</button>
                </form>
                @foreach($safetyActivity->evaluations as $ev)
                    <div class="border-top pt-2 small"><strong>Rating {{ $ev->rating }}/5</strong> oleh {{ $ev->evaluator->name }}: {{ $ev->summary }}</div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
