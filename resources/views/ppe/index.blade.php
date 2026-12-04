@extends('layouts.app')
@section('title', 'PPE Management')
@section('page_title', 'PPE Management (Pengelolaan APD)')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span>Persediaan APD (Stok Berjalan)</span>
                <a href="{{ route('export.ppe') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Kode</th><th>Nama APD</th><th>Kategori</th><th>Stok</th><th>Min</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr class="{{ $item->current_stock <= $item->minimum_stock ? 'table-warning' : '' }}">
                            <td class="fw-semibold">{{ $item->code }}</td>
                            <td>{{ $item->name }} @if($item->size) ({{ $item->size }}) @endif</td>
                            <td>{{ $item->category }}</td>
                            <td class="fw-bold">{{ $item->current_stock }} {{ $item->unit }}</td>
                            <td>{{ $item->minimum_stock }}</td>
                            <td>
                                <button class="btn btn-xs btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#inModal{{ $item->id }}">+ Stok</button>
                                <button class="btn btn-xs btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#inspModal{{ $item->id }}">Inspeksi</button>

                                <div class="modal fade" id="inModal{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-sm">
                                        <form class="modal-content" method="POST" action="{{ route('ppe.items.stock-in', $item) }}">
                                            @csrf
                                            <div class="modal-header"><h6 class="modal-title">Stok Masuk: {{ $item->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <div class="mb-2"><label class="form-label small">Jumlah</label><input type="number" name="quantity" min="1" class="form-control form-control-sm" required></div>
                                                <div class="mb-2"><label class="form-label small">No. Batch</label><input type="text" name="batch_number" class="form-control form-control-sm"></div>
                                                <div class="mb-2"><label class="form-label small">Catatan</label><input type="text" name="notes" class="form-control form-control-sm"></div>
                                            </div>
                                            <div class="modal-footer"><button class="btn btn-success btn-sm">Simpan</button></div>
                                        </form>
                                    </div>
                                </div>

                                <div class="modal fade" id="inspModal{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-sm">
                                        <form class="modal-content" method="POST" action="{{ route('ppe.items.inspect', $item) }}">
                                            @csrf
                                            <div class="modal-header"><h6 class="modal-title">Inspeksi Kondisi: {{ $item->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <div class="mb-2">
                                                    <label class="form-label small">Kondisi</label>
                                                    <select name="condition" class="form-select form-select-sm">
                                                        <option value="Layak">Layak</option><option value="Perlu Perbaikan">Perlu Perbaikan</option>
                                                        <option value="Rusak">Rusak</option><option value="Kedaluwarsa">Kedaluwarsa</option>
                                                    </select>
                                                </div>
                                                <div class="mb-2"><label class="form-label small">Jumlah Diperiksa</label><input type="number" name="quantity_checked" value="1" min="1" class="form-control form-control-sm" required></div>
                                                <div class="mb-2"><label class="form-label small">Jumlah Rusak/Kedaluwarsa</label><input type="number" name="quantity_damaged" value="0" min="0" class="form-control form-control-sm" required></div>
                                                <div class="mb-2"><label class="form-label small">Catatan</label><input type="text" name="notes" class="form-control form-control-sm"></div>
                                            </div>
                                            <div class="modal-footer"><button class="btn btn-primary btn-sm">Simpan</button></div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold">Permintaan Kebutuhan APD</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light"><tr><th>No. Permintaan</th><th>Pemohon</th><th>Item & Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($requests as $req)
                        <tr>
                            <td class="fw-semibold">{{ $req->request_number }}</td>
                            <td>{{ $req->requester->name }}</td>
                            <td>
                                @foreach($req->items as $ri)
                                    <div>{{ $ri->item->name }}: minta {{ $ri->requested_qty }} (distribusi: {{ $ri->distributed_qty }}, pengadaan: {{ $ri->procurement_qty }})</div>
                                @endforeach
                            </td>
                            <td><span class="badge bg-{{ $req->status === 'Selesai' ? 'success' : 'warning text-dark' }}">{{ $req->status }}</span></td>
                            <td>
                                @if(in_array($req->status, ['Diajukan', 'Sebagian Terpenuhi', 'Perlu Pengadaan']))
                                @can('ppe.manage')
                                <form method="POST" action="{{ route('ppe.requests.process', $req) }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="approve_distribute">
                                    <button class="btn btn-xs btn-primary btn-sm">Proses & Distribusi</button>
                                </form>
                                @endcan
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-arrow-left-right me-1 text-primary"></i> Riwayat Mutasi Stok APD (Ledger)</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead><tr><th>Waktu</th><th>APD</th><th>Tipe</th><th>Qty</th><th>Saldo Akhir</th><th>Catatan</th></tr></thead>
                    <tbody>
                        @forelse($transactions as $tx)
                        <tr>
                            <td>{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="fw-semibold">{{ $tx->item->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $tx->transaction_type === 'in' ? 'success' : ($tx->transaction_type === 'out' ? 'primary' : 'danger') }}">
                                    {{ strtoupper($tx->transaction_type) }}
                                </span>
                            </td>
                            <td>{{ $tx->quantity }}</td>
                            <td class="fw-bold">{{ $tx->balance_after }}</td>
                            <td class="text-muted">{{ $tx->notes }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Ajukan Permintaan APD</div>
            <div class="card-body">
                <form method="POST" action="{{ route('ppe.requests.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Jenis APD</label>
                        <select name="ppe_item_id" class="form-select form-select-sm" required>
                            @foreach($items as $it)<option value="{{ $it->id }}">{{ $it->name }} (Stok: {{ $it->current_stock }})</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small">Jumlah</label><input type="number" name="requested_qty" min="1" value="1" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Penerima</label><input type="text" name="recipient_name" class="form-control form-control-sm" required></div>
                    <div class="mb-3"><label class="form-label small">Alasan Kebutuhan</label><textarea name="reason" class="form-control form-control-sm" rows="2" required></textarea></div>
                    <button class="btn btn-primary btn-sm w-100">Ajukan Permintaan</button>
                </form>
            </div>
        </div>

        @can('ppe.manage')
        <div class="card">
            <div class="card-header bg-white fw-semibold">Tambah Master APD</div>
            <div class="card-body">
                <form method="POST" action="{{ route('ppe.items.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Kode APD</label><input type="text" name="code" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Nama APD</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small">Kategori</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="head">Pelindung Kepala</option><option value="eye">Pelindung Mata</option>
                            <option value="respiratory">Pernapasan</option><option value="hand">Tangan</option>
                            <option value="foot">Kaki</option><option value="fall_protection">Fall Protection</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4"><label class="form-label small">Satuan</label><input type="text" name="unit" value="pcs" class="form-control form-control-sm" required></div>
                        <div class="col-4"><label class="form-label small">Stok Awal</label><input type="number" name="initial_stock" value="10" min="0" class="form-control form-control-sm" required></div>
                        <div class="col-4"><label class="form-label small">Stok Min</label><input type="number" name="minimum_stock" value="5" min="0" class="form-control form-control-sm" required></div>
                    </div>
                    <button class="btn btn-outline-primary btn-sm w-100">Simpan Master APD</button>
                </form>
            </div>
        </div>
        @endcan
    </div>
</div>
@endsection
