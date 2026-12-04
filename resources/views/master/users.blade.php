@extends('layouts.app')
@section('title', 'Manajemen Akun & Role')
@section('page_title', 'Manajemen Akun & Role')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Buat Akun Baru</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.users.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Nama</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Password (min 8)</label><input type="password" name="password" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Jabatan</label><input type="text" name="position" class="form-control form-control-sm"></div>
                    <div class="mb-2">
                        <label class="form-label small">Perusahaan</label>
                        <select name="company_id" class="form-select form-select-sm">
                            <option value="">-- Internal / Umum --</option>
                            @foreach($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Area (Opsional)</label>
                        <select name="area_id" class="form-select form-select-sm">
                            <option value="">-- Semua Area --</option>
                            @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Role</label>
                        @foreach($roles as $role)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" id="role_{{ $role->id }}">
                            <label class="form-check-label small" for="role_{{ $role->id }}">{{ $role->name }}</label>
                        </div>
                        @endforeach
                    </div>
                    <button class="btn btn-primary btn-sm w-100">Simpan Akun</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Daftar Pengguna</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Nama / Email</th><th>Perusahaan</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td><div class="fw-semibold">{{ $u->name }}</div><div class="text-muted">{{ $u->email }}</div></td>
                            <td>{{ $u->company->name ?? 'Internal' }}</td>
                            <td>@foreach($u->roles as $r)<span class="badge bg-primary-subtle text-primary">{{ $r->name }}</span>@endforeach</td>
                            <td>{!! $u->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#userModal{{ $u->id }}">Edit</button>
                                <div class="modal fade" id="userModal{{ $u->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-sm">
                                        <form class="modal-content" method="POST" action="{{ route('master.users.roles', $u) }}">
                                            @csrf @method('PUT')
                                            <div class="modal-header"><h6 class="modal-title">Edit Role: {{ $u->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                @foreach($roles as $role)
                                                <div class="form-check mb-1">
                                                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" @checked($u->hasRole($role->name))>
                                                    <label class="form-check-label small">{{ $role->name }}</label>
                                                </div>
                                                @endforeach
                                                <hr>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($u->is_active)>
                                                    <label class="form-check-label small">Akun Aktif</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer"><button class="btn btn-primary btn-sm">Update</button></div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $users->links() }}</div>
        </div>
    </div>
</div>
@endsection
