<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Safety Observation - HSSE</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hsse-theme.css') }}" rel="stylesheet">
</head>
<body class="hsse-field-screen py-4">
<div class="container" style="max-width: 620px;">
    @if(session('success'))
        <div class="hsse-alert hsse-alert-success mb-4" role="status">
            <i class="bi bi-check-circle-fill fs-4 flex-shrink-0" aria-hidden="true"></i>
            <div>
                <div class="fw-bold mb-1">Laporan Terkirim ke Antrean HSSE</div>
                <div>{{ session('success') }}</div>
                <div class="small mt-2">
                    <strong>Langkah selanjutnya:</strong> Simpan kode di atas. Petugas HSSE akan meninjau laporan Anda dan menentukan tindakan perbaikan bila diperlukan.
                </div>
            </div>
        </div>
    @endif

    <div class="hsse-card">
        <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/hsse-logo.png') }}" alt="Logo HSSE" class="rounded-2 bg-white border p-1" style="width: 36px; height: 36px; object-fit: contain;">
                <h1 class="h5 fw-bold mb-0">Lacak Status Laporan</h1>
            </div>
            <a href="{{ route('public.observation.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Buat Laporan
            </a>
        </div>
        <div class="hsse-card-body">
            <form method="GET" class="d-flex gap-2 mb-4">
                <input type="text" name="code" value="{{ $code }}" class="form-control font-mono" placeholder="Masukkan kode (misal: OBS-DEMO01)" required aria-label="Kode pelacakan laporan">
                <button type="submit" class="btn btn-primary flex-shrink-0">Lacak Status</button>
            </form>

            @if($code)
                @if($observation)
                    <div class="hsse-panel-subtle border">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span class="font-mono fw-bold fs-5">{{ $observation->tracking_code }}</span>
                            <x-status-badge :status="$observation->status" />
                        </div>
                        <div class="mb-2">
                            <x-status-badge :status="$observation->category" />
                        </div>
                        <div class="small text-muted mb-1">
                            <i class="bi bi-geo-alt me-1" aria-hidden="true"></i><strong>Lokasi:</strong> {{ $observation->location_text }}
                        </div>
                        <div class="small text-muted">
                            <i class="bi bi-clock me-1" aria-hidden="true"></i><strong>Dilaporkan:</strong> {{ $observation->created_at->format('d/m/Y H:i') }} WIB
                        </div>
                        @if($observation->review_notes)
                            <hr class="my-3">
                            <div class="small">
                                <strong>Tindak Lanjut HSSE:</strong>
                                <div class="mt-1">{{ $observation->review_notes }}</div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="hsse-alert hsse-alert-warning">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
                        <div>Kode laporan <strong class="font-mono">{{ $code }}</strong> tidak ditemukan. Periksa kembali huruf dan angka kode Anda.</div>
                    </div>
                @endif
            @endif

            <div class="mt-4 pt-3 border-top text-center">
                <a href="{{ route('login') }}" class="small text-decoration-none text-muted">Masuk ke Sistem Internal HSSE →</a>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('js/hsse-ui.js') }}"></script>
</body>
</html>
