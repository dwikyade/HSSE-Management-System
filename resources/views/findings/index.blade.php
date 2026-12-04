@extends('layouts.app')
@section('title', 'Temuan & Corrective Action')
@section('page_title', 'Temuan & Corrective Action (CAPA)')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(['Open','Assigned','In Progress','Submitted for Verification','Rework','Closed'] as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
            <select name="priority" class="form-select form-select-sm">
                <option value="">Semua Prioritas</option>
                @foreach(['Low','Medium','High','Critical'] as $pr)
                    <option value="{{ $pr }}" @selected(request('priority') == $pr)>{{ $pr }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
        <a href="{{ route('export.findings') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>No. Temuan</th><th>Judul</th><th>Sumber</th><th>Prioritas</th><th>PIC & Tenggat</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($findings as $f)
                @php $ca = $f->correctiveActions->first(); @endphp
                <tr>
                    <td><a href="{{ route('findings.show', $f) }}" class="fw-semibold text-decoration-none">{{ $f->finding_number }}</a></td>
                    <td>{{ $f->title }}</td>
                    <td>{{ $f->source_type }}</td>
                    <td><span class="badge bg-{{ in_array($f->priority, ['High','Critical']) ? 'danger' : 'warning text-dark' }}">{{ $f->priority }}</span></td>
                    <td>{{ $ca?->pic?->name ?? '-' }} @if($ca) <div class="text-muted">Due: {{ $ca->due_date->format('d/m/Y') }}</div> @endif</td>
                    <td><span class="badge bg-{{ $f->status === 'Closed' ? 'success' : 'info' }}">{{ $f->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada temuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $findings->links() }}</div>
</div>
@endsection
