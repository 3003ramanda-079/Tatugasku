@extends('layouts.tugasku')
@section('title', $user->exists ? 'Edit Akun' : 'Tambah Akun')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0">{{ $user->exists ? 'Edit Akun' : 'Tambah Akun' }}</h3>
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="row g-3">
        @csrf
        @if($user->exists) @method('PUT') @endif
        <div class="col-md-6"><label class="form-label fw-semibold">Nama</label><input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label fw-semibold">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label fw-semibold">Password @if($user->exists)<span class="text-muted fw-normal">(kosongkan bila tidak diganti)</span>@endif</label>
            <input type="password" name="password" class="form-control" @required(! $user->exists)></div>
        <div class="col-md-6"><label class="form-label fw-semibold">Ulangi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
        <div class="col-md-6"><label class="form-label fw-semibold">Role</label>
            <select name="role" class="form-select">
                <option value="user" @selected(old('role', $user->role) === 'user')>User (mahasiswa)</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select></div>
        <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="aktif" @checked(old('is_active', $user->is_active ?? true))>
            <label class="form-check-label fw-semibold" for="aktif">Akun aktif</label></div></div>
        <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
    </form>
</div></div>
@endsection
