<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Safety Observation - HSSE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
<div class="container" style="max-width: 680px;">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-warning text-dark py-3 rounded-top-4">
            <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-diamond me-2"></i>Pelaporan Safety Observation (Publik)</h5>
            <small>Laporkan kondisi atau perilaku tidak aman tanpa perlu login.</small>
        </div>
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger small"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <form method="POST" action="{{ route('public.observation.store') }}" enctype="multipart/form-data">
                @csrf
                {{-- Honeypot anti-spam --}}
                <input type="text" name="website_url" class="d-none" tabindex="-1" autocomplete="off">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Pelapor (Opsional)</label>
                        <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" class="form-control form-control-sm" placeholder="Anonim jika dikosongkan">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kontak / No. HP (Opsional)</label>
                        <input type="text" name="reporter_contact" value="{{ old('reporter_contact') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori Observasi *</label>
                        <select name="category" class="form-select form-select-sm" required>
                            <option value="Kondisi Tidak Aman">Kondisi Tidak Aman (Unsafe Condition)</option>
                            <option value="Perilaku Tidak Aman">Perilaku Tidak Aman (Unsafe Act)</option>
                            <option value="Near Miss">Near Miss</option>
                            <option value="Positif">Observasi Positif</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Area (Opsional)</label>
                        <select name="area_id" class="form-select form-select-sm">
                            <option value="">-- Pilih Area --</option>
                            @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Lokasi Temuan *</label>
                        <input type="text" name="location_text" value="{{ old('location_text') }}" class="form-control form-control-sm" placeholder="Misal: Gudang B dekat pintu timur" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Temuan *</label>
                        <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Jelaskan kondisi/perilaku yang ditemukan..." required>{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Foto Temuan (JPG/PNG, max 5MB)</label>
                        <input type="file" name="photo" accept="image/*" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('public.observation.track') }}" class="small text-decoration-none">Sudah punya kode laporan? Lacak status</a>
                        <button class="btn btn-warning fw-semibold px-4">Kirim Laporan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
