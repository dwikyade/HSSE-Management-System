@extends('layouts.app')
@section('title', 'Safety Observation')
@section('page_title', 'Antrean Review Safety Observation')

@section('content')
<div class="hsse-card">
    <div class="hsse-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select w-auto" aria-label="Filter status">
                <option value="">Semua Status</option>
                @foreach(['Baru','Ditinjau','Ditindaklanjuti','Selesai','Tidak Valid'] as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
            <select name="category" class="form-select w-auto" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach(['Kondisi Tidak Aman','Perilaku Tidak Aman','Near Miss','Positif'] as $cat)
                    <option value="{{ $cat }}" @selected(request('category') == $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Terapkan Filter</button>
        </form>
        <a href="{{ route('public.observation.create') }}" target="_blank" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Buat Laporan Publik
        </a>
    </div>

    <table class="table hsse-table hsse-table-stack mb-0">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Pelapor</th>
                <th>Dilaporkan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($observations as $obs)
            <tr class="hsse-row-clickable" data-href="{{ route('observations.show', $obs) }}">
                <td data-label="Kode">
                    <a href="{{ route('observations.show', $obs) }}" class="font-mono fw-semibold text-decoration-none">{{ $obs->tracking_code }}</a>
                </td>
                <td data-label="Kategori"><x-status-badge :status="$obs->category" /></td>
                <td data-label="Lokasi">{{ $obs->location_text }}</td>
                <td data-label="Pelapor">{{ $obs->reporter_name }}</td>
                <td data-label="Dilaporkan">{{ $obs->created_at->format('d/m/Y H:i') }}</td>
                <td data-label="Status"><x-status-badge :status="$obs->status" /></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-0">
                    <x-empty-state
                        icon="bi-eye-slash"
                        title="Belum ada laporan Safety Observation"
                        description="Laporan kondisi atau perilaku tidak aman yang dikirim pekerja akan muncul di sini."
                        :actionUrl="route('public.observation.create')"
                        actionLabel="Buka Form Pelaporan"
                    />
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($observations->hasPages())
    <div class="hsse-card-body border-top">{{ $observations->links() }}</div>
    @endif
</div>
@endsection
