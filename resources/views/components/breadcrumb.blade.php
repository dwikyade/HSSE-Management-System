@props(['items' => []])

<nav class="hsse-breadcrumb" aria-label="Breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="bi bi-house-door me-1"></i>Beranda</a>
    @foreach($items as $item)
        <i class="bi bi-chevron-right small text-muted" aria-hidden="true"></i>
        @if(!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span class="text-dark fw-semibold">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
