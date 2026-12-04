@extends('layouts.app')
@section('title', 'Audit Trail')
@section('page_title', 'Audit Trail / Riwayat Aktivitas')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Log Aktivitas Sistem</span>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari deskripsi...">
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Waktu</th><th>Pengguna</th><th>Modul</th><th>Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $log->user->name ?? 'Sistem / Publik' }}</td>
                    <td><span class="badge bg-secondary">{{ $log->module }}</span></td>
                    <td><code>{{ $log->action }}</code></td>
                    <td>{{ $log->description }}</td>
                    <td class="text-muted">{{ $log->ip_address }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $logs->links() }}</div>
</div>
@endsection
