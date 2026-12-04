@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page_title', 'Pusat Notifikasi')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-bold">Daftar Notifikasi</span>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">Tandai Semua Sudah Dibaca</button>
        </form>
    </div>
    <div class="list-group list-group-flush">
        @forelse($notifications as $notif)
            <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 {{ $notif->read_at ? '' : 'bg-light' }} p-3">
                <div>
                    <div class="fw-semibold">{{ $notif->data['title'] ?? 'Notifikasi' }}</div>
                    <div class="small text-muted">{{ $notif->data['message'] ?? '' }}</div>
                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                </div>
                @if(!$notif->read_at)
                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Buka Detail</button>
                </form>
                @endif
            </div>
        @empty
            <x-empty-state icon="bi-bell-slash" title="Tidak ada notifikasi" description="Pengingat pengukuran gas, review dokumen, dan tindakan korektif akan muncul di sini." />
        @endforelse
    </div>
    @if($notifications->hasPages())<div class="hsse-card-body border-top">{{ $notifications->links() }}</div>@endif
</div>
@endsection
