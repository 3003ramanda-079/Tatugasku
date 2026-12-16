@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
    <h3 class="fw-bold mb-1">Selamat datang kembali 👋</h3>
    <p class="text-muted mb-4">Masuk untuk melihat tugas kuliahmu.</p>

    @if(session('status'))<div class="alert alert-warning">{{ session('status') }}</div>@endif
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus></div>
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="pw" class="form-control" required>
                <button class="btn btn-outline-secondary" type="button" onclick="pw.type = pw.type === 'password' ? 'text' : 'password'"><i class="bi bi-eye"></i></button></div>
        </div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
        <button class="btn btn-grad w-100 py-2">Masuk</button>
    </form>

    <p class="text-center mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar sekarang</a></p>
@endsection
