@extends('layouts.app')
@section('title', 'Safety Activity')
@section('page_title', 'Safety Activity (Program & Kegiatan Keselamatan)')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <form method="GET" class="d-flex gap-2">
            <select name="activity_type" class="form-select form-select-sm">
                <option value="">Semua Jenis</option>
                @foreach(['toolbox_meeting'=>'Toolbox Meeting','safety_induction'=>'Safety Induction','training'=>'Training','safety_campaign'=>'Safety Campaign','drill'=>'Drill'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('activity_type') == $k)>{{ $v }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
        @can('activity.create')
        <a href="{{ route('safety-activities.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Buat Kegiatan</a>
        @endcan
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>No. Kegiatan</th><th>Judul</th><th>Jenis</th><th>Jadwal</th><th>Area</th><th>Peserta</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($activities as $act)
                <tr>
                    <td><a href="{{ route('safety-activities.show', $act) }}" class="fw-semibold text-decoration-none">{{ $act->activity_number }}</a></td>
                    <td>{{ $act->title }}</td>
                    <td>{{ $act->activity_type }}</td>
                    <td>{{ $act->scheduled_start->format('d/m/Y H:i') }}</td>
                    <td>{{ $act->area->name ?? '-' }}</td>
                    <td>{{ $act->attendances->where('attendance_status', 'Hadir')->count() }} / {{ $act->participants->count() }} hadir</td>
                    <td><span class="badge bg-info">{{ $act->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada program kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $activities->links() }}</div>
</div>
@endsection
