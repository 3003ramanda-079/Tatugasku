@extends('layouts.tugasku')
@section('title', 'Manajemen User')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="page-title mb-1"><i class="bi bi-people-fill text-primary me-1"></i> Manajemen User</h3>
        <p class="text-muted mb-0">Kelola akun, pantau aktivitas, dan status mahasiswa.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Akun
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between">
                <div><div class="text-muted small">Total Akun</div><h3 class="fw-bold mb-0">{{ $statistik['total'] }}</h3></div>
                <i class="bi bi-people text-primary fs-2"></i>
            </div>
            <small class="text-muted">Seluruh pengguna terdaftar</small>
        </div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between">
                <div><div class="text-muted small">Administrator</div><h3 class="fw-bold mb-0">{{ $statistik['admin'] }}</h3></div>
                <i class="bi bi-shield-lock text-danger fs-2"></i>
            </div>
            <small class="text-muted">Akun dengan akses admin</small>
        </div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between">
                <div><div class="text-muted small">Mahasiswa Aktif</div><h3 class="fw-bold mb-0">{{ $statistik['aktif'] }}</h3></div>
                <i class="bi bi-person-check text-success fs-2"></i>
            </div>
            <small class="text-muted">Akun mahasiswa aktif</small>
        </div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between">
                <div><div class="text-muted small">Akun Nonaktif</div><h3 class="fw-bold mb-0">{{ $statistik['nonaktif'] }}</h3></div>
                <i class="bi bi-person-x text-secondary fs-2"></i>
            </div>
            <small class="text-muted">Akun yang dinonaktifkan</small>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter dan Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-lg-4">
                <label class="form-label small fw-semibold">Kata kunci</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, email, atau nomor WhatsApp">
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label small fw-semibold">Role</label>
                <select name="role" class="form-select">
                    <option value="">Semua role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="user" @selected(request('role') === 'user')>Mahasiswa</option>
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label small fw-semibold">Status akun</label>
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label small fw-semibold">WhatsApp</label>
                <select name="whatsapp" class="form-select">
                    <option value="">Semua</option>
                    <option value="aktif" @selected(request('whatsapp') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('whatsapp') === 'nonaktif')>Tidak aktif</option>
                </select>
            </div>
            <div class="col-lg-2 d-flex align-items-end gap-2">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-0">Daftar Pengguna</h5>
            <small class="text-muted">Informasi akun dan ringkasan aktivitas tugas</small>
        </div>
        <span class="badge text-bg-primary">{{ $users->total() }} akun ditemukan</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Pengguna</th>
                    <th>Role / Status</th>
                    <th>WhatsApp</th>
                    <th class="text-center">Total Tugas</th>
                    <th class="text-center">Selesai</th>
                    <th>Bergabung</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $u)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($u->fotoUrl())
                                <img src="{{ $u->fotoUrl() }}" class="avatar avatar-sm" alt="">
                            @else
                                <span class="avatar avatar-sm">{{ $u->inisial() }}</span>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $u->isAdmin() ? 'text-bg-danger' : 'text-bg-info' }}">{{ $u->isAdmin() ? 'Admin' : 'Mahasiswa' }}</span>
                        <div class="mt-1"><span class="badge {{ $u->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
                    </td>
                    <td>
                        @if($u->no_wa)
                            <div>{{ $u->no_wa }}</div>
                            <small class="{{ $u->wa_aktif ? 'text-success' : 'text-muted' }}">
                                <i class="bi bi-whatsapp"></i> {{ $u->wa_aktif ? 'Aktif' : 'Nonaktif' }}
                            </small>
                        @else
                            <span class="text-muted small">Belum diisi</span>
                        @endif
                    </td>
                    <td class="text-center fw-semibold">{{ $u->tasks_count }}</td>
                    <td class="text-center">
                        <span class="text-success fw-semibold">{{ $u->tasks_selesai_count }}</span>
                        <small class="text-muted d-block">{{ max(0, $u->tasks_count - $u->tasks_selesai_count) }} belum selesai</small>
                    </td>
                    <td>
                        <small>{{ $u->created_at?->format('d/m/Y') ?? '-' }}</small>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            @if(!$u->isAdmin())
                                <a href="{{ route('admin.mahasiswa', $u) }}" class="btn btn-sm btn-info text-white" title="Detail aktivitas"><i class="bi bi-bar-chart-line"></i></a>
                            @endif
                            <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-warning" title="Edit akun"><i class="bi bi-pencil-square"></i></a>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($u->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus akun"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-5">
                    <i class="bi bi-person-x fs-1 text-muted"></i>
                    <p class="text-muted mb-0 mt-2">Tidak ada pengguna yang cocok dengan pencarian.</p>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white">{{ $users->links() }}</div>
    @endif
</div>
@endsection