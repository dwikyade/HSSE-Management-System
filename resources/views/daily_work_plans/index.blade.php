@extends('layouts.app')
@section('title', 'Daily Work Plan')
@section('page_title', 'Daily Work Plan (Rencana Kerja Harian)')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small mb-1">Tanggal</label><input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm"></div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Area</label>
                <select name="area_id" class="form-select form-select-sm">
                    <option value="">Semua Area</option>
                    @foreach($areas as $a)<option value="{{ $a->id }}" @selected($areaId == $a->id)>{{ $a->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

<div class="row g-3">
    @can('daily_work_plan.create')
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Tambah Rencana Kerja</div>
            <div class="card-body">
                <form method="POST" action="{{ route('daily-work-plans.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Tanggal</label><input type="date" name="plan_date" value="{{ $date }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small">Area</label>
                        <select name="area_id" class="form-select form-select-sm" required>
                            @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Tautkan Permit (Opsional)</label>
                        <select name="permit_id" class="form-select form-select-sm">
                            <option value="">-- Tanpa Permit --</option>
                            @foreach($activePermits as $ap)<option value="{{ $ap->id }}">{{ $ap->permit_number }} - {{ Str::limit($ap->work_title, 25) }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small">Nama Pekerjaan</label><input type="text" name="job_title" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">PIC Pelaksana</label><input type="text" name="pic_name" class="form-control form-control-sm"></div>
                    <div class="mb-2"><label class="form-label small">Jumlah Pekerja</label><input type="number" name="planned_workers_count" value="1" min="0" class="form-control form-control-sm" required></div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label small">Mulai</label><input type="time" name="start_time" value="08:00" class="form-control form-control-sm"></div>
                        <div class="col-6"><label class="form-label small">Selesai</label><input type="time" name="end_time" value="17:00" class="form-control form-control-sm"></div>
                    </div>
                    <button class="btn btn-primary btn-sm w-100">Simpan Rencana</button>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <div class="col-md-8">
        @forelse($plans as $plan)
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between">
                <span>{{ $plan->area->name }} ({{ $plan->plan_number }})</span>
                <span class="text-muted small">{{ $plan->plan_date->format('d/m/Y') }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Pekerjaan</th><th>Ref. Permit</th><th>PIC & Pekerja</th><th>Jam</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($plan->items as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->job_title }}</td>
                            <td>@if($item->permit)<a href="{{ route('permits.show', $item->permit) }}">{{ $item->permit->permit_number }}</a>@else - @endif</td>
                            <td>{{ $item->pic_name ?? '-' }} ({{ $item->planned_workers_count }} org)</td>
                            <td>{{ $item->start_time }} - {{ $item->end_time }}</td>
                            <td>
                                <form method="POST" action="{{ route('daily-work-plans.items.status', $item) }}">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        @foreach(['Draft','Direncanakan','Berlangsung','Selesai','Dibatalkan'] as $st)
                                            <option value="{{ $st }}" @selected($item->status === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @empty
        <div class="card"><div class="card-body text-center text-muted py-5">Tidak ada rencana kerja pada tanggal {{ $date }}.</div></div>
        @endforelse
    </div>
</div>
@endsection
