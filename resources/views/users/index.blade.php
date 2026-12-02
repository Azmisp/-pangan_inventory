@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="container-fluid p-0">

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3"><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}</div>
    @endif

    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Daftar Hak Akses Pengguna</h4>
            </div>
            <button class="btn btn-primary btn-sm fw-semibold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna Baru
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-light text-muted">
                    <tr style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th class="ps-3">Nama Pengguna</th>
                        <th>Alamat Email</th>
                        <th>Peranan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <span class="fw-bold text-dark">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td><span class="badge rounded px-3 py-1 bg-light text-dark border">{{ $user->role }}</span></td>
                        <td><span class="badge bg-success rounded-pill px-3" style="font-size: 0.6rem;">Aktif</span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-outline-info px-2 py-1" onclick="showDetail('{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}')" style="border-radius: 6px;">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary px-2 py-1" style="border-radius: 6px;"><i class="bi bi-pencil-square"></i></a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="mb-0" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="border-radius: 6px;"><i class="bi bi-shield-x"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('users.store') }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header border-0"><h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Peran</label>
                    <select name="role" class="form-select">
                        <option value="Admin">Admin</option>
                        <!-- <option value="User">User</option> -->
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0"><h5 class="modal-title fw-bold">Detail Pengguna</h5></div>
            <div class="modal-body">
                <p><strong>Nama:</strong> <span id="detName"></span></p>
                <p><strong>Email:</strong> <span id="detEmail"></span></p>
                <p><strong>Role:</strong> <span id="detRole"></span></p>
            </div>
            <div class="modal-footer border-0"><button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button></div>
        </div>
    </div>
</div>

<script>
    function showDetail(name, email, role) {
        document.getElementById('detName').innerText = name;
        document.getElementById('detEmail').innerText = email;
        document.getElementById('detRole').innerText = role;
        new bootstrap.Modal(document.getElementById('modalDetail')).show();
    }
</script>
@endsection