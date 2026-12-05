<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - HSSE Management System</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hsse-theme.css') }}" rel="stylesheet">
</head>
<body class="py-4 py-md-5 d-flex align-items-center min-vh-100">
<div class="container" style="max-width: 460px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <img src="{{ asset('images/hsse-logo.png') }}" alt="Logo HSSE" class="rounded-2 bg-white border p-1" style="width: 46px; height: 46px; object-fit: contain;">
        <div>
            <h1 class="h5 fw-bold mb-0">HSSE Management System</h1>
            <div class="small text-muted">Keselamatan, Kesehatan Kerja &amp; Pengendalian Risiko</div>
        </div>
    </div>

    <div class="hsse-card">
        <div class="hsse-card-body">
            <h2 class="h6 fw-bold mb-1">Masuk ke Akun Internal</h2>
            <p class="small text-muted mb-4">Gunakan email dan password yang terdaftar.</p>

            @if($errors->any())
                <div class="hsse-alert hsse-alert-danger mb-3" role="alert">
                    <i class="bi bi-exclamation-circle-fill flex-shrink-0" aria-hidden="true"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="emailInput">Email</label>
                    <input type="email" name="email" id="emailInput" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" placeholder="nama@hsse.test" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="passwordInput">Password</label>
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan password" required>
                </div>
                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small" for="remember">Pertahankan sesi login</label>
                </div>
                <button type="submit" class="btn btn-primary w-100" data-loading-text="Memeriksa akun...">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Masuk ke Sistem
                </button>
            </form>

            @if(app()->environment('local'))
            <div class="mt-4 pt-3 border-top">
                <div class="small fw-semibold text-muted mb-2">Isi Cepat Akun Pengujian (Local):</div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach([
                        'admin@hsse.test' => 'Admin',
                        'hsse@hsse.test' => 'HSSE',
                        'spv@hsse.test' => 'SPV Area',
                        'vendor@hsse.test' => 'Vendor',
                        'inspector@hsse.test' => 'Inspector',
                        'pic@hsse.test' => 'PIC CA',
                        'gudang@hsse.test' => 'Gudang APD',
                    ] as $em => $lbl)
                        <button type="button" class="btn btn-outline-secondary btn-sm" style="min-height: 36px; font-size: 12px;" onclick="fillDemo('{{ $em }}')">{{ $lbl }}</button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="hsse-card mt-3">
        <div class="hsse-card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small">
                <div class="fw-semibold">Temukan bahaya di lapangan?</div>
                <div class="text-muted">Laporkan langsung tanpa perlu login.</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('public.observation.track') }}" class="btn btn-outline-secondary">Lacak</a>
                <a href="{{ route('public.observation.create') }}" class="btn btn-primary">
                    <i class="bi bi-camera" aria-hidden="true"></i> Lapor
                </a>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('js/hsse-ui.js') }}"></script>
<script>
function fillDemo(email) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passwordInput').value = 'password';
}
</script>
</body>
</html>
