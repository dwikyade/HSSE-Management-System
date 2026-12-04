@if(session('success'))
    <div class="hsse-alert hsse-alert-success mb-4" role="status">
        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if(session('error'))
    <div class="hsse-alert hsse-alert-danger mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1">{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if($errors->any())
    <div class="hsse-alert hsse-alert-danger mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1">
            <div class="fw-semibold mb-1">Periksa kembali data yang Anda masukkan:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
