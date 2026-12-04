@extends('layouts.app')
@section('title', 'Daily Work Plan')
@section('page_title', 'Daily Work Plan (Rencana Kerja Harian)')

@section('content')
<div class="hsse-card mb-4">
    <div class="hsse-card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-3"><label class="form-label">Tanggal</label><input type="date" name="date" value="{{ $date }}" class="form-control"></div>
            <div class="col-6 col-md-3">
                <label class="form-label">Area</label>
                <select name="area_id" class="form-select"><option value="">Semua Area</option>@foreach($areas as $a)<option value="{{ $a->id }}" @selected($areaId == $a->id)>{{ $a->name }}</option>@endforeach</select>
            </div>
            <div class="col-12 col-md-2"><button type="submit" class="btn btn-outline-secondary w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

<div class="row g-4">
    @can('daily_work_plan.create')
    <div class="col-lg-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Tambah Rencana Kerja</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('daily-work-plans.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Tanggal</label><input type="date" name="plan_date" value="{{ $date }}" class="form-control" required></div>
                    <div>
                        <label class="form-label">Area</label>
                        <select name="area_id" class="form-select" required>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select>
                    </div>
                    <div>
                        <label class="form-label">Tautkan Permit (Opsional)</label>
                        <select name="permit_id" class="form-select"><option value="">-- Tanpa Permit --</option>@foreach($activePermits as $ap)<option value="{{ $ap->id }}">{{ $ap->permit_number }} - {{ Str::limit($ap->work_title, 25) }}</option>@endforeach</select>
                    </div>
                    <div><label class="form-label">Nama Pekerjaan <span class="text-danger">*</span></label><input type="text" name="job_title" class="form-control" required></div>
                    <div><label class="form-label">PIC Pelaksana</label><input type="text" name="pic_name" class="form-control"></div>
                    <div><label class="form-label">Jumlah Pekerja</label><input type="number" name="planned_workers_count" value="1" min="0" class="form-control tabular-nums" required></div>
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label">Mulai</label><input type="time" name="start_time" value="08:00" class="form-control"></div>
                        <div class="col-6"><label class="form-label">Selesai</label><input type="time" name="end_time" value="17:00" class="form-control"></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Rencana Kerja</button>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <div class="@can('daily_work_plan.create') col-lg-8 @else col-12 @endcan">
        @forelse($plans as $plan)
        <div class="hsse-card mb-3">
            <div class="hsse-card-header fw-bold d-flex justify-content-between align-items-center">
                <span>{{ $plan->area->name }} <span class="font-mono small text-muted ms-1">({{ $plan->plan_number }})</span></span>
                <span class="text-muted small tabular-nums">{{ $plan->plan_date->format('d/m/Y') }}</span>
            </div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Pekerjaan</th><th>Ref. Permit</th><th>PIC &amp; Pekerja</th><th>Jam</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($plan->items as $item)
                    <tr>
                        <td data-label="Pekerjaan" class="fw-semibold">{{ $item->job_title }}</td>
                        <td data-label="Permit">@if($item->permit)<a href="{{ route('permits.show', $item->permit) }}" class="font-mono">{{ $item->permit->permit_number }}</a>@else - @endif</td>
                        <td data-label="PIC & Pekerja">{{ $item->pic_name ?? '-' }} <span class="tabular-nums">({{ $item->planned_workers_count }} org)</span></td>
                        <td data-label="Jam" class="tabular-nums">{{ $item->start_time }} – {{ $item->end_time }}</td>
                        <td data-label="Status">
                            @can('daily_work_plan.create')
                            <form method="POST" action="{{ route('daily-work-plans.items.status', $item) }}">
                                @csrf @method('PATCH')
                                <select name="status" class="form-select" onchange="this.form.submit()" aria-label="Status item {{ $item->job_title }}">
                                    @foreach(['Draft','Direncanakan','Berlangsung','Selesai','Dibatalkan'] as $st)
                                        <option value="{{ $st }}" @selected($item->status === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </form>
                            @else
                                <x-status-badge :status="$item->status" />
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @empty
        <div class="hsse-card">
            <x-empty-state icon="bi-calendar-x" title="Tidak ada rencana kerja pada tanggal ini" description="Pilih tanggal lain atau tambahkan rencana kerja baru." />
        </div>
        @endforelse
    </div>
</div>
@endsection
