@extends('layouts.app')
@section('title', 'Pengaturan HSSE')
@section('page_title', 'Pengaturan Sistem & Parameter HSSE')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header fw-bold">Konfigurasi Parameter Operasional &amp; Keselamatan</div>
    <div class="hsse-card-body">
        <form method="POST" action="{{ route('master.settings.update') }}">
            @csrf @method('PUT')
            @foreach($settings as $group => $items)
                <h6 class="text-uppercase text-muted small fw-bold mt-3 mb-3 border-bottom pb-2">{{ $group }}</h6>
                <div class="row g-3 mb-4">
                    @foreach($items as $setting)
                        <div class="col-md-6">
                            <label class="form-label">{{ $setting->label }}</label>
                            <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control tabular-nums">
                            @if($setting->description)<div class="form-text">{{ $setting->description }}</div>@endif
                        </div>
                    @endforeach
                </div>
            @endforeach
            <button type="submit" class="btn btn-primary">Simpan Pengaturan Sistem</button>
        </form>
    </div>
</div>
@endsection
