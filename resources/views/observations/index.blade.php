@extends('layouts.app')
@section('title', 'Safety Observation')
@section('page_title', 'Antrean Review Safety Observation')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(['Baru','Ditinjau','Ditindaklanjuti','Selesai','Tidak Valid'] as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
        <a href="{{ route('public.observation.create') }}" target="_blank" class="btn btn-sm btn-warning text-dark">Buka Form Publik</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Kode</th><th>Kategori</th><th>Lokasi</th><th>Pelapor</th><th>Tanggal</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($observations as $obs)
                <tr>
                    <td><a href="{{ route('observations.show', $obs) }}" class="fw-semibold text-decoration-none">{{ $obs->tracking_code }}</a></td>
                    <td>{{ $obs->category }}</td>
                    <td>{{ $obs->location_text }}</td>
                    <td>{{ $obs->reporter_name }}</td>
                    <td>{{ $obs->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="badge bg-{{ $obs->status === 'Baru' ? 'danger' : ($obs->status === 'Selesai' ? 'success' : 'info') }}">{{ $obs->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan observasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $observations->links() }}</div>
</div>
@endsection
