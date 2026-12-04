@extends('layouts.app')
@section('title', 'Temuan & Corrective Action')
@section('page_title', 'Temuan & Corrective Action (CAPA)')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select w-auto" aria-label="Filter status temuan">
                <option value="">Semua Status</option>
                @foreach(['Open','Assigned','In Progress','Submitted for Verification','Rework','Closed'] as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
            <select name="priority" class="form-select w-auto" aria-label="Filter prioritas temuan">
                <option value="">Semua Prioritas</option>
                @foreach(['Critical','High','Medium','Low'] as $pr)
                    <option value="{{ $pr }}" @selected(request('priority') == $pr)>{{ $pr }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Terapkan Filter</button>
        </form>
        <a href="{{ route('export.findings') }}" class="btn btn-outline-secondary">
            <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> Ekspor CSV
        </a>
    </div>

    <table class="table hsse-table hsse-table-stack mb-0">
        <thead>
            <tr>
                <th>No. Temuan</th>
                <th>Judul Temuan</th>
                <th>Prioritas</th>
                <th>PIC &amp; Tenggat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($findings as $f)
            @php
                $ca = $f->correctiveActions->first();
                $overdueDays = ($ca && $ca->status !== 'Closed' && $ca->due_date->isPast())
                    ? $ca->due_date->diffInDays(now()->startOfDay())
                    : 0;
            @endphp
            <tr class="hsse-row-clickable" data-href="{{ route('findings.show', $f) }}">
                <td data-label="No. Temuan">
                    <a href="{{ route('findings.show', $f) }}" class="font-mono fw-semibold text-decoration-none">{{ $f->finding_number }}</a>
                    <div class="small text-muted">{{ $f->source_type }}</div>
                </td>
                <td data-label="Judul">{{ $f->title }}</td>
                <td data-label="Prioritas"><x-status-badge :status="$f->priority" /></td>
                <td data-label="PIC & Tenggat">
                    <div class="fw-medium">{{ $ca?->pic?->name ?? '-' }}</div>
                    @if($ca)
                        <div class="small text-muted tabular-nums">Tenggat: {{ $ca->due_date->format('d/m/Y') }}</div>
                        @if($overdueDays > 0)
                            <span class="hsse-badge hsse-badge-danger mt-1">
                                <i class="bi bi-clock-history" aria-hidden="true"></i> Terlambat {{ $overdueDays }} hari
                            </span>
                        @endif
                    @endif
                </td>
                <td data-label="Status"><x-status-badge :status="$f->status" /></td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-0">
                    <x-empty-state
                        icon="bi-check2-circle"
                        title="Tidak ada temuan ditemukan"
                        description="Belum ada temuan inspeksi atau observasi yang sesuai dengan filter."
                    />
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($findings->hasPages())
    <div class="hsse-card-body border-top">{{ $findings->links() }}</div>
    @endif
</div>
@endsection
