@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Daftar Notifikasi</span>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="btn btn-sm btn-outline-primary">Tandai Semua Sudah Dibaca</button>
        </form>
    </div>
    <div class="list-group list-group-flush">
        @forelse($notifications as $notif)
            <div class="list-group-item d-flex justify-content-between align-items-center {{ $notif->read_at ? '' : 'bg-light' }}">
                <div>
                    <div class="fw-semibold">{{ $notif->data['title'] ?? 'Notifikasi' }}</div>
                    <div class="small text-muted">{{ $notif->data['message'] ?? '' }}</div>
                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                </div>
                @if(!$notif->read_at)
                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                    @csrf
                    <button class="btn btn-sm btn-primary">Buka</button>
                </form>
                @endif
            </div>
        @empty
            <div class="p-4 text-center text-muted">Belum ada notifikasi.</div>
        @endforelse
    </div>
    <div class="card-footer bg-white">{{ $notifications->links() }}</div>
</div>
@endsection
