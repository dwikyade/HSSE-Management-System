@extends('layouts.app')
@section('title', 'Safety Activity')
@section('page_title', 'Safety Activity (Program & Kegiatan Keselamatan)')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="activity_type" class="form-select w-auto" aria-label="Filter jenis kegiatan">
                <option value="">Semua Jenis Kegiatan</option>
                @foreach(['toolbox_meeting'=>'Toolbox Meeting','safety_induction'=>'Safety Induction','training'=>'Training','safety_campaign'=>'Safety Campaign','drill'=>'Drill'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('activity_type') == $k)>{{ $v }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Terapkan Filter</button>
        </form>
        @can('activity.create')
        <a href="{{ route('safety-activities.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> Buat Kegiatan Baru</a>
        @endcan
    </div>

    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>No. Kegiatan</th><th>Judul</th><th>Jenis</th><th>Jadwal</th><th>Area</th><th>Kehadiran</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($activities as $act)
            <tr class="hsse-row-clickable" data-href="{{ route('safety-activities.show', $act) }}">
                <td data-label="No. Kegiatan"><a href="{{ route('safety-activities.show', $act) }}" class="font-mono fw-semibold text-decoration-none">{{ $act->activity_number }}</a></td>
                <td data-label="Judul">{{ $act->title }}</td>
                <td data-label="Jenis">{{ $act->activity_type }}</td>
                <td data-label="Jadwal" class="tabular-nums">{{ $act->scheduled_start->format('d/m/Y H:i') }}</td>
                <td data-label="Area">{{ $act->area->name ?? '-' }}</td>
                <td data-label="Kehadiran" class="tabular-nums">{{ $act->attendances->where('attendance_status', 'Hadir')->count() }} / {{ $act->participants->count() }} hadir</td>
                <td data-label="Status"><x-status-badge :status="$act->status" /></td>
            </tr>
            @empty
            <tr><td colspan="7" class="p-0"><x-empty-state icon="bi-megaphone" title="Belum ada program kegiatan" description="Buat jadwal toolbox meeting, safety induction, training, atau drill." :actionUrl="auth()->user()->can('activity.create') ? route('safety-activities.create') : null" actionLabel="Buat Kegiatan" /></td></tr>
            @endforelse
        </tbody>
    </table>
    @if($activities->hasPages())<div class="hsse-card-body border-top">{{ $activities->links() }}</div>@endif
</div>
@endsection
