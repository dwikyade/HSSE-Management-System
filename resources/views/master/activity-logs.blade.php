@extends('layouts.app')
@section('title', 'Audit Trail')
@section('page_title', 'Audit Trail / Riwayat Aktivitas')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-bold">Log Aktivitas Sistem</span>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari deskripsi aktivitas...">
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
        </form>
    </div>
    <table class="table hsse-table hsse-table-stack mb-0">
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Modul</th><th>Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td data-label="Waktu" class="tabular-nums">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                <td data-label="Pengguna">{{ $log->user->name ?? 'Sistem / Publik' }}</td>
                <td data-label="Modul"><span class="hsse-badge hsse-badge-neutral">{{ $log->module }}</span></td>
                <td data-label="Aksi"><code>{{ $log->action }}</code></td>
                <td data-label="Deskripsi">{{ $log->description }}</td>
                <td data-label="IP" class="font-mono text-muted">{{ $log->ip_address }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-0"><x-empty-state icon="bi-clock-history" title="Belum ada aktivitas tercatat" description="Riwayat tindakan pengguna akan muncul di sini untuk kebutuhan audit." /></td></tr>
            @endforelse
        </tbody>
    </table>
    @if($logs->hasPages())<div class="hsse-card-body border-top">{{ $logs->links() }}</div>@endif
</div>
@endsection
