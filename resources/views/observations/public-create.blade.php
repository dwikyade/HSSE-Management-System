<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Safety Observation - HSSE</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hsse-theme.css') }}" rel="stylesheet">
</head>
<body class="hsse-field-screen py-3 py-md-4">
<div class="container" style="max-width: 640px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('images/hsse-logo.png') }}" alt="Logo HSSE" class="rounded-2 bg-white border p-1" style="width: 42px; height: 42px; object-fit: contain;">
            <div>
                <h1 class="h5 fw-bold mb-0">Lapor Safety Observation</h1>
                <div class="small text-muted">Pelaporan cepat tanpa login (&lt; 1 menit)</div>
            </div>
        </div>
        <a href="{{ route('public.observation.track') }}" class="btn btn-outline-secondary">
            <i class="bi bi-search" aria-hidden="true"></i> Lacak
        </a>
    </div>

    <x-alert-flash />

    <form method="POST" action="{{ route('public.observation.store') }}" enctype="multipart/form-data" id="observationForm" class="hsse-card">
        @csrf
        {{-- Honeypot anti-spam --}}
        <input type="text" name="website_url" class="d-none" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="hsse-card-body d-flex flex-column gap-4">
            {{-- 1. Kategori / Tingkat Keparahan via Segmented Chips --}}
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">1. Apa yang ditemukan? <span class="text-danger">*</span></label>
                    <span class="small text-muted font-mono" id="liveTimestamp">{{ now()->format('d/m/Y H:i') }} WIB</span>
                </div>
                @php $selectedCat = old('category', 'Kondisi Tidak Aman'); @endphp
                <div class="hsse-chip-group" role="radiogroup" aria-label="Kategori observasi">
                    <div>
                        <input class="hsse-chip-input" type="radio" name="category" id="cat_unsafe_cond" value="Kondisi Tidak Aman" data-tone="warning" @checked($selectedCat === 'Kondisi Tidak Aman') required>
                        <label class="hsse-chip-label" for="cat_unsafe_cond">
                            <i class="bi bi-exclamation-triangle-fill text-warning" aria-hidden="true"></i>
                            <span>Kondisi Tidak Aman</span>
                        </label>
                    </div>
                    <div>
                        <input class="hsse-chip-input" type="radio" name="category" id="cat_unsafe_act" value="Perilaku Tidak Aman" data-tone="warning" @checked($selectedCat === 'Perilaku Tidak Aman')>
                        <label class="hsse-chip-label" for="cat_unsafe_act">
                            <i class="bi bi-person-exclamation text-warning" aria-hidden="true"></i>
                            <span>Perilaku Tidak Aman</span>
                        </label>
                    </div>
                    <div>
                        <input class="hsse-chip-input" type="radio" name="category" id="cat_nearmiss" value="Near Miss" data-tone="danger" @checked($selectedCat === 'Near Miss')>
                        <label class="hsse-chip-label" for="cat_nearmiss">
                            <i class="bi bi-lightning-fill text-danger" aria-hidden="true"></i>
                            <span>Near Miss (Hampir Celaka)</span>
                        </label>
                    </div>
                    <div>
                        <input class="hsse-chip-input" type="radio" name="category" id="cat_positive" value="Positif" data-tone="success" @checked($selectedCat === 'Positif')>
                        <label class="hsse-chip-label" for="cat_positive">
                            <i class="bi bi-hand-thumbs-up-fill text-success" aria-hidden="true"></i>
                            <span>Temuan Positif</span>
                        </label>
                    </div>
                </div>
                @error('category')
                    <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            {{-- 2. Lokasi (Area & Lokasi Spesifik dengan smart default) --}}
            <div>
                <label class="form-label" for="locationText">2. Di mana lokasinya? <span class="text-danger">*</span></label>
                <div class="row g-2">
                    <div class="col-12 col-sm-5">
                        <select name="area_id" id="areaSelect" class="form-select @error('area_id') is-invalid @enderror" aria-label="Pilih Area Kerja">
                            <option value="">-- Pilih Area --</option>
                            @foreach($areas as $a)
                                <option value="{{ $a->id }}" @selected(old('area_id') == $a->id)>{{ $a->name }}</option>
                            @endforeach
                        </select>
                        @error('area_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-sm-7">
                        <input type="text" name="location_text" id="locationText" value="{{ old('location_text') }}"
                               class="form-control @error('location_text') is-invalid @enderror"
                               placeholder="Contoh: Pintu Timur Gudang B" required>
                        @error('location_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-text">Lokasi terakhir otomatis diingat di perangkat ini untuk pelaporan cepat.</div>
            </div>

            {{-- 3. Deskripsi Singkat --}}
            <div>
                <label class="form-label" for="descriptionInput">3. Jelaskan singkat apa yang terjadi / terlihat <span class="text-danger">*</span></label>
                <textarea name="description" id="descriptionInput" rows="3"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Contoh: Kabel listrik terkelupas tergenang air di jalur pejalan kaki." required>{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- 4. Upload Foto Langsung dari Kamera + Pratinjau --}}
            <div>
                <label class="form-label" for="photoInput">4. Foto Kondisi (Opsional, direkomendasikan)</label>
                <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png" capture="environment" class="d-none">
                <label for="photoInput" class="hsse-camera-dropzone" id="photoDropzone">
                    <i class="bi bi-camera-fill fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <div class="fw-semibold text-dark">Ambil Foto / Pilih Gambar</div>
                        <div class="small text-muted">Format JPG/PNG, maksimal 5 MB</div>
                    </div>
                </label>
                <div id="photoPreviewWrap" class="d-none mt-2 border rounded p-2 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-semibold text-success" id="photoFileMeta"><i class="bi bi-check-circle-fill me-1"></i>Foto siap dikirim</span>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="removePhotoBtn">Hapus Foto</button>
                    </div>
                    <img id="photoPreviewImg" src="" alt="Pratinjau foto temuan" class="img-fluid rounded" style="max-height: 220px;">
                </div>
                <div id="photoClientError" class="text-danger small mt-1 d-none"></div>
                @error('photo')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            {{-- Detail Tambahan (Progressive Disclosure) --}}
            <details class="hsse-panel-subtle">
                <summary class="fw-semibold small" style="cursor: pointer;">
                    Detail Opsional: Identitas Pelapor (kosongkan bila anonim)
                </summary>
                <div class="row g-2 mt-2">
                    <div class="col-12 col-sm-6">
                        <label class="form-label small" for="reporterName">Nama Pelapor</label>
                        <input type="text" name="reporter_name" id="reporterName" value="{{ old('reporter_name') }}" class="form-control" placeholder="Anonim">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label small" for="reporterContact">No. HP / Kontak</label>
                        <input type="text" name="reporter_contact" id="reporterContact" value="{{ old('reporter_contact') }}" class="form-control" placeholder="08xx...">
                    </div>
                </div>
            </details>

            {{-- Primary CTA (Single Primary Button) --}}
            <div class="pt-2">
                <button type="submit" class="btn btn-primary w-100" data-loading-text="Mengirim laporan...">
                    <i class="bi bi-send-fill" aria-hidden="true"></i> Kirim Laporan
                </button>
                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="small text-decoration-none text-muted">Masuk ke Sistem Internal →</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="{{ asset('js/hsse-ui.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const areaSelect = document.getElementById('areaSelect');
    const locationInput = document.getElementById('locationText');
    const photoInput = document.getElementById('photoInput');
    const previewWrap = document.getElementById('photoPreviewWrap');
    const previewImg = document.getElementById('photoPreviewImg');
    const photoMeta = document.getElementById('photoFileMeta');
    const photoErr = document.getElementById('photoClientError');
    const removeBtn = document.getElementById('removePhotoBtn');

    // Smart defaults: restore last area & location if empty
    if (!areaSelect.value && localStorage.getItem('hsse_last_area')) {
        areaSelect.value = localStorage.getItem('hsse_last_area');
    }
    if (!locationInput.value && localStorage.getItem('hsse_last_location')) {
        locationInput.value = localStorage.getItem('hsse_last_location');
    }

    document.getElementById('observationForm').addEventListener('submit', () => {
        if (areaSelect.value) localStorage.setItem('hsse_last_area', areaSelect.value);
        if (locationInput.value) localStorage.setItem('hsse_last_location', locationInput.value);
    });

    // Live clock update every 30s
    setInterval(() => {
        const now = new Date();
        const pad = n => String(n).padStart(2, '0');
        document.getElementById('liveTimestamp').textContent =
            `${pad(now.getDate())}/${pad(now.getMonth() + 1)}/${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())} WIB`;
    }, 30000);

    // Direct camera/photo preview + client size validation
    photoInput.addEventListener('change', () => {
        photoErr.classList.add('d-none');
        const file = photoInput.files[0];
        if (!file) {
            previewWrap.classList.add('d-none');
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            photoErr.textContent = 'Ukuran foto melebihi 5 MB. Pilih atau kompres foto terlebih dahulu.';
            photoErr.classList.remove('d-none');
            photoInput.value = '';
            previewWrap.classList.add('d-none');
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImg.src = e.target.result;
            const mb = (file.size / (1024 * 1024)).toFixed(2);
            photoMeta.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>${file.name} (${mb} MB)`;
            previewWrap.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });

    removeBtn.addEventListener('click', () => {
        photoInput.value = '';
        previewWrap.classList.add('d-none');
        previewImg.src = '';
    });
});
</script>
</body>
</html>
