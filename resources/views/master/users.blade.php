@extends('layouts.app')
@section('title', 'Manajemen Akun & Role')
@section('page_title', 'Manajemen Akun & Role')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Buat Akun Pengguna</div>
            <div class="hsse-card-body">
                <form method="POST" action="{{ route('master.users.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div><label class="form-label">Nama <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                    <div><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" required></div>
                    <div><label class="form-label">Password (min 8 karakter) <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" required></div>
                    <div><label class="form-label">Jabatan</label><input type="text" name="position" class="form-control"></div>
                    <div><label class="form-label">Perusahaan</label><select name="company_id" class="form-select"><option value="">-- Internal / Umum --</option>@foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div><label class="form-label">Area (Opsional)</label><select name="area_id" class="form-select"><option value="">-- Semua Area --</option>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></div>
                    <div>
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        @foreach($roles as $role)
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" id="role_{{ $role->id }}">
                            <label class="form-check-label small" for="role_{{ $role->id }}">{{ $role->name }}</label>
                        </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Akun Baru</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="hsse-card">
            <div class="hsse-card-header fw-bold">Daftar Pengguna</div>
            <table class="table hsse-table hsse-table-stack mb-0">
                <thead><tr><th>Nama &amp; Email</th><th>Perusahaan</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td data-label="Pengguna"><div class="fw-semibold">{{ $u->name }}</div><div class="small text-muted">{{ $u->email }}</div></td>
                        <td data-label="Perusahaan">{{ $u->company->name ?? 'Internal' }}</td>
                        <td data-label="Role">@foreach($u->roles as $r)<span class="hsse-badge hsse-badge-info me-1">{{ $r->name }}</span>@endforeach</td>
                        <td data-label="Status"><x-status-badge :status="$u->is_active ? 'Aktif' : 'Dibatalkan'" /></td>
                        <td data-label="Aksi">
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#userModal{{ $u->id }}">Ubah Role</button>
                            <div class="modal fade" id="userModal{{ $u->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form class="modal-content" method="POST" action="{{ route('master.users.roles', $u) }}">
                                        @csrf @method('PUT')
                                        <div class="modal-header"><h6 class="modal-title fw-bold">Edit Role: {{ $u->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body">
                                            @foreach($roles as $role)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" @checked($u->hasRole($role->name))>
                                                <label class="form-check-label">{{ $role->name }}</label>
                                            </div>
                                            @endforeach
                                            <hr>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($u->is_active)>
                                                <label class="form-check-label fw-semibold">Akun Aktif</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan Perubahan Role</button></div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-0"><x-empty-state icon="bi-person-gear" title="Belum ada pengguna" description="Buat akun pengguna dan tetapkan role aksesnya." /></td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($users->hasPages())<div class="hsse-card-body border-top">{{ $users->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
