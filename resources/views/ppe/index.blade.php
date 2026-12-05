@extends('layouts.app')
@section('title', 'PPE Management')
@section('page_title', 'PPE Management (Pengelolaan APD)')

@section('content')
<div class="row g-4">
    <div class="col-lg-8 d-flex flex-column gap-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Persediaan APD (Stok Berjalan)</span>
                <a href="{{ route('export.ppe') }}" class="btn btn-outline-secondary"><i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV</a>
            </div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Kode</th><th>Nama APD</th><th>Kategori</th><th>Stok</th><th>Min</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($items as $item)
                    <tr>
                        <td data-label="Kode" class="font-mono fw-semibold">{{ $item->code }}</td>
                        <td data-label="Nama">{{ $item->name }} @if($item->size) ({{ $item->size }}) @endif</td>
                        <td data-label="Kategori">{{ $item->category }}</td>
                        <td data-label="Stok" class="fw-bold tabular-nums">
                            {{ $item->current_stock }} {{ $item->unit }}
                            @if($item->current_stock <= $item->minimum_stock)
                                <div class="mt-1"><span class="hsse-badge hsse-badge-warning"><i class="bi bi-exclamation-triangle-fill"></i> Stok Minimum</span></div>
                            @endif
                        </td>
                        <td data-label="Min" class="tabular-nums">{{ $item->minimum_stock }}</td>
                        <td data-label="Aksi">
                            @can('ppe.manage')
                            <div class="d-flex flex-wrap gap-1 justify-content-end justify-content-md-start">
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#inModal{{ $item->id }}">+ Stok</button>
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#inspModal{{ $item->id }}">Inspeksi</button>
                            </div>
                            <div class="modal fade" id="inModal{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form class="modal-content" method="POST" action="{{ route('ppe.items.stock-in', $item) }}">
                                        @csrf
                                        <div class="modal-header"><h6 class="modal-title fw-bold">Stok Masuk: {{ $item->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body d-flex flex-column gap-3">
                                            <div><label class="form-label">Jumlah Masuk</label><input type="number" name="quantity" min="1" class="form-control tabular-nums" required></div>
                                            <div><label class="form-label">No. Batch</label><input type="text" name="batch_number" class="form-control"></div>
                                            <div><label class="form-label">Catatan</label><input type="text" name="notes" class="form-control"></div>
                                        </div>
                                        <div class="modal-footer"><button type="submit" class="btn btn-primary">Catat Stok Masuk</button></div>
                                    </form>
                                </div>
                            </div>
                            <div class="modal fade" id="inspModal{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form class="modal-content" method="POST" action="{{ route('ppe.items.inspect', $item) }}">
                                        @csrf
                                        <div class="modal-header"><h6 class="modal-title fw-bold">Inspeksi Kondisi: {{ $item->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body d-flex flex-column gap-3">
                                            <div>
                                                <label class="form-label">Kondisi APD</label>
                                                <select name="condition" class="form-select"><option value="Layak">Layak</option><option value="Perlu Perbaikan">Perlu Perbaikan</option><option value="Rusak">Rusak</option><option value="Kedaluwarsa">Kedaluwarsa</option></select>
                                            </div>
                                            <div><label class="form-label">Jumlah Diperiksa</label><input type="number" name="quantity_checked" value="1" min="1" class="form-control tabular-nums" required></div>
                                            <div><label class="form-label">Jumlah Rusak/Kedaluwarsa</label><input type="number" name="quantity_damaged" value="0" min="0" class="form-control tabular-nums" required></div>
                                            <div><label class="form-label">Catatan</label><input type="text" name="notes" class="form-control"></div>
                                        </div>
                                        <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan Inspeksi APD</button></div>
                                    </form>
                                </div>
                            </div>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-0"><x-empty-state icon="bi-shield-plus" title="Belum ada master APD" description="Tambahkan jenis APD dan stok awal untuk mulai mencatat persediaan." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Permintaan Kebutuhan APD</div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>No. Permintaan</th><th>Pemohon</th><th>Item &amp; Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td data-label="No." class="font-mono fw-semibold">{{ $req->request_number }}</td>
                        <td data-label="Pemohon">{{ $req->requester->name }}</td>
                        <td data-label="Item">
                            @foreach($req->items as $ri)
                                <div>{{ $ri->item->name }}: minta <strong>{{ $ri->requested_qty }}</strong> <small class="text-muted">(distribusi: {{ $ri->distributed_qty }}, pengadaan: {{ $ri->procurement_qty }})</small></div>
                            @endforeach
                        </td>
                        <td data-label="Status"><x-status-badge :status="$req->status" /></td>
                        <td data-label="Aksi">
                            @if(in_array($req->status, ['Diajukan', 'Sebagian Terpenuhi', 'Perlu Pengadaan']))
                            @can('ppe.manage')
                            <form method="POST" action="{{ route('ppe.requests.process', $req) }}">
                                @csrf
                                <input type="hidden" name="action" value="approve_distribute">
                                <button type="submit" class="btn btn-primary">Proses &amp; Distribusikan</button>
                            </form>
                            @endcan
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-0"><x-empty-state icon="bi-cart-plus" title="Belum ada permintaan APD" description="Permintaan APD dari pekerja akan tampil di sini untuk diproses." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Riwayat Mutasi Stok APD (Ledger)</div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Waktu</th><th>APD</th><th>Tipe</th><th>Qty</th><th>Saldo Akhir</th><th>Catatan</th></tr></thead>
                <tbody>
                    @forelse($transactions as $tx)
                    <tr>
                        <td data-label="Waktu" class="tabular-nums">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                        <td data-label="APD" class="fw-semibold">{{ $tx->item->name ?? '-' }}</td>
                        <td data-label="Tipe"><x-status-badge :status="$tx->transaction_type === 'in' ? 'Layak' : ($tx->transaction_type === 'out' ? 'Berlangsung' : 'Tidak Layak')" /> <span class="font-mono small ms-1">{{ strtoupper($tx->transaction_type) }}</span></td>
                        <td data-label="Qty" class="tabular-nums">{{ $tx->quantity }}</td>
                        <td data-label="Saldo Akhir" class="fw-bold tabular-nums">{{ $tx->balance_after }}</td>
                        <td data-label="Catatan" class="text-muted">{{ $tx->notes }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-0"><x-empty-state icon="bi-arrow-left-right" title="Belum ada mutasi stok" description="Pencatatan stok masuk, distribusi, dan penyesuaian akan muncul di sini." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-4 d-flex flex-column gap-4">
        @can('ppe.request')
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Ajukan Permintaan APD</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('ppe.requests.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div>
                        <label class="form-label">Jenis APD</label>
                        <select name="ppe_item_id" class="form-select" required>@foreach($items as $it)<option value="{{ $it->id }}">{{ $it->name }} (Stok: {{ $it->current_stock }})</option>@endforeach</select>
                    </div>
                    <div><label class="form-label">Jumlah</label><input type="number" name="requested_qty" min="1" value="1" class="form-control tabular-nums" required></div>
                    <div><label class="form-label">Penerima</label><input type="text" name="recipient_name" class="form-control" required></div>
                    <div><label class="form-label">Alasan Kebutuhan</label><textarea name="reason" class="form-control" rows="2" required></textarea></div>
                    <button type="submit" class="btn btn-primary w-100">Kirim Permintaan APD</button>
                </form>
            </div>
        </div>
        @endcan

        @can('ppe.manage')
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Tambah Master APD</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('ppe.items.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Kode APD</label><input type="text" name="code" class="form-control" required></div>
                    <div><label class="form-label">Nama APD</label><input type="text" name="name" class="form-control" required></div>
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="head">Pelindung Kepala</option><option value="eye">Pelindung Mata</option>
                            <option value="respiratory">Pernapasan</option><option value="hand">Tangan</option>
                            <option value="foot">Kaki</option><option value="fall_protection">Fall Protection</option>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-4"><label class="form-label">Satuan</label><input type="text" name="unit" value="pcs" class="form-control" required></div>
                        <div class="col-4"><label class="form-label">Stok Awal</label><input type="number" name="initial_stock" value="10" min="0" class="form-control tabular-nums" required></div>
                        <div class="col-4"><label class="form-label">Min</label><input type="number" name="minimum_stock" value="5" min="0" class="form-control tabular-nums" required></div>
                    </div>
                    <button type="submit" class="btn btn-outline-secondary w-100">Simpan Master APD</button>
                </form>
            </div>
        </div>
        @endcan
    </div>
</div>
@endsection
