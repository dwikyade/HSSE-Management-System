<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="0;url={{ auth()->check() ? route('dashboard') : route('login') }}">
    <title>HSSE Management System</title>
    <link href="{{ asset('css/hsse-theme.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="hsse-card text-center" style="max-width: 420px;">
        <div class="hsse-card-body">
            <div class="h5 fw-bold mb-2">HSSE Management System</div>
            <p class="small text-muted mb-3">Mengalihkan ke halaman yang sesuai…</p>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">
                Lanjutkan
            </a>
        </div>
    </div>
</body>
</html>
