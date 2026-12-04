<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HSSE Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: radial-gradient(circle at top right, #1e3a8a 0%, #0f172a 60%, #020617 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card { border-radius: 16px; border: 1px solid rgba(255,255,255,0.1); }
        .demo-btn { font-size: 0.72rem; padding: 4px 8px; border-radius: 6px; }
    </style>
</head>
<body class="py-4">
<div class="container">
    <div class="row justify-content-center align-items-center g-4">
        <div class="col-lg-5 d-none d-lg-block text-white pe-lg-5">
            <div class="d-inline-flex align-items-center gap-2 bg-warning text-dark px-3 py-1 rounded-pill small fw-semibold mb-3">
                <i class="bi bi-shield-check"></i> Health, Safety, Security & Environment
            </div>
            <h1 class="fw-bold display-6 mb-3">HSSE Management System</h1>
            <p class="text-white-50 mb-4">
                Platform terintegrasi untuk pengelolaan Izin Kerja (e-Permit), JSA, HIRA, Daily Work Plan, Manpower, Inspeksi Peralatan, Safety Observation, Safety Activity, dan APD.
            </p>
            <div class="d-flex flex-column gap-2 small text-white-50">
                <div><i class="bi bi-check-circle-fill text-success me-2"></i> Alur persetujuan berjenjang & penerbitan PDF terkendali</div>
                <div><i class="bi bi-check-circle-fill text-success me-2"></i> Pemantauan gas ruang terbatas & auto-suspend</div>
                <div><i class="bi bi-check-circle-fill text-success me-2"></i> Pelaporan Safety Observation publik tanpa login</div>
            </div>
        </div>

        <div class="col-md-7 col-lg-5">
            <div class="card login-card shadow-lg bg-white">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-shield-lock fs-4"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Masuk ke Sistem</h4>
                        <p class="text-muted small mb-0">Gunakan akun terdaftar untuk mengakses modul HSSE</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger small rounded-3">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" id="emailInput" value="{{ old('email') }}" class="form-control" placeholder="nama@hsse.test" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Masuk</button>
                    </form>

                    @if(app()->environment('local'))
                    <div class="mt-4 pt-3 border-top">
                        <div class="small text-muted fw-semibold mb-2">Quick-Fill Akun Demo (Local):</div>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach([
                                'admin@hsse.test' => 'Admin',
                                'hsse@hsse.test' => 'HSSE',
                                'spv@hsse.test' => 'SPV Area',
                                'vendor@hsse.test' => 'Vendor',
                                'inspector@hsse.test' => 'Inspector',
                                'pic@hsse.test' => 'PIC CA',
                                'gudang@hsse.test' => 'Gudang APD',
                            ] as $em => $lbl)
                                <button type="button" class="btn btn-outline-secondary demo-btn" onclick="fillDemo('{{ $em }}')">{{ $lbl }}</button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <hr class="my-4">
                    <div class="text-center">
                        <a href="{{ route('public.observation.create') }}" class="btn btn-warning text-dark btn-sm w-100 fw-semibold">
                            <i class="bi bi-camera me-1"></i> Lapor Safety Observation (Tanpa Login)
                        </a>
                        <a href="{{ route('public.observation.track') }}" class="d-inline-block mt-2 small text-decoration-none">
                            Lacak Status Laporan Observasi →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function fillDemo(email) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passwordInput').value = 'password';
}
</script>
</body>
</html>
