@props([
    'icon' => 'bi-inbox',
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia.',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="text-center py-5 px-3">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border mb-3" style="width: 56px; height: 56px;">
        <i class="bi {{ $icon }} fs-4 text-muted" aria-hidden="true"></i>
    </div>
    <h6 class="fw-semibold mb-1">{{ $title }}</h6>
    <p class="small text-muted mb-3">{{ $description }}</p>
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-primary">{{ $actionLabel }}</a>
    @endif
</div>
