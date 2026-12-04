<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Safety Observation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
<div class="container" style="max-width: 600px;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Lacak Status Laporan Safety Observation</h5>
            <form method="GET" class="d-flex gap-2 mb-4">
                <input type="text" name="code" value="{{ $code }}" class="form-control" placeholder="Masukkan kode (contoh: OBS-XXXXXX)" required>
                <button class="btn btn-primary">Lacak</button>
            </form>

            @if($code)
                @if($observation)
                    <div class="border rounded p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>{{ $observation->tracking_code }}</strong>
                            <span class="badge bg-info">{{ $observation->status }}</span>
                        </div>
                        <div class="small text-muted mb-1">Kategori: {{ $observation->category }} | Lokasi: {{ $observation->location_text }}</div>
                        <div class="small">Dilaporkan: {{ $observation->created_at->format('d/m/Y H:i') }}</div>
                        @if($observation->review_notes)
                            <hr class="my-2">
                            <div class="small"><strong>Catatan Tindak Lanjut HSSE:</strong> {{ $observation->review_notes }}</div>
                        @endif
                    </div>
                @else
                    <div class="alert alert-warning small">Kode laporan <strong>{{ $code }}</strong> tidak ditemukan.</div>
                @endif
            @endif

            <div class="mt-3 text-center">
                <a href="{{ route('public.observation.create') }}" class="small text-decoration-none">Buat Laporan Baru</a> |
                <a href="{{ route('login') }}" class="small text-decoration-none">Login Internal</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
