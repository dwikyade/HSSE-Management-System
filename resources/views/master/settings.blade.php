@extends('layouts.app')
@section('title', 'Pengaturan HSSE')
@section('page_title', 'Pengaturan Sistem & Parameter HSSE')

@section('content')
<div class="card">
    <div class="card-header bg-white fw-semibold">Konfigurasi Parameter Operasional & Keselamatan</div>
    <div class="card-body">
        <form method="POST" action="{{ route('master.settings.update') }}">
            @csrf @method('PUT')
            @foreach($settings as $group => $items)
                <h6 class="text-uppercase text-muted small fw-bold mt-3 mb-2 border-bottom pb-1">{{ $group }}</h6>
                <div class="row g-3 mb-3">
                    @foreach($items as $setting)
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ $setting->label }}</label>
                            <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control form-control-sm">
                            @if($setting->description)<div class="form-text small">{{ $setting->description }}</div>@endif
                        </div>
                    @endforeach
                </div>
            @endforeach
            <button class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
