@extends('layouts.tugasku')
@section('title', $mhs->name)

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-person-lines-fill text-primary me-1"></i> Detail Mahasiswa</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a href="{{ route('users.edit', $mhs) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Akun</a>
    </div>
</div>

<div class="card mb-3"><div class="card-body d-flex align-items-center gap-3 flex-wrap">
    @if($mhs->fotoUrl())<img src="{{ $mhs->fotoUrl() }}" class="avatar avatar-lg" alt="">@else<span class="avatar avatar-lg">{{ $mhs->inisial() }}</span>@endif
    <div class="flex-grow-1">
        <h5 class="mb-0">{{ $mhs->name }}</h5>
        <div class="text-muted">{{ $mhs->email }}</div>
        <div class="small text-muted">Terdaftar {{ $mhs->created_at->locale('id')->translatedFormat('d F Y') }}</div>
    </div>
    <span class="badge {{ $mhs->is_active ? 'text-bg-success' : 'text-bg-secondary' }} fs-6">{{ $mhs->is_active ? 'Aktif' : 'Nonaktif' }}</span>
</div></div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="stat-card bg-g-blue"><div class="num">{{ $mhs->tugas_total }}</div><div class="label">Total Tugas</div><i class="bi bi-journal-text stat-icon"></i></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card bg-g-green"><div class="num">{{ $mhs->tugas_selesai }}</div><div class="label">Selesai</div><div class="sub">{{ $mhs->persen }}% penyelesaian</div><i class="bi bi-check-circle stat-icon"></i></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card bg-g-purple"><div class="num">{{ $mhs->tugas_proses + $mhs->tugas_belum }}</div><div class="label">Belum Selesai</div><div class="sub">{{ $mhs->tugas_proses }} proses &middot; {{ $mhs->tugas_belum }} belum</div><i class="bi bi-hourglass-split stat-icon"></i></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card {{ $mhs->tugas_terlambat > 0 ? 'bg-g-red' : 'bg-g-teal' }}"><div class="num">{{ $mhs->tugas_terlambat }}</div><div class="label">Terlambat</div><i class="bi bi-exclamation-triangle stat-icon"></i></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Tugas</h5>
                <a href="{{ route('admin.tugas', ['user' => $mhs->id]) }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            @forelse($tugas as $t)
                @php($u = $t->urgensi())
                <div class="card matkul-strip mb-2" style="--c: {{ $t->mataKuliah->warna }}"><div class="card-body py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <a href="{{ route('tugas.show', $t) }}" class="fw-semibold text-body text-decoration-none">{{ $t->judul }}</a>
                        <div class="small text-muted">{{ $t->mataKuliah->nama }} &middot; {{ $t->deadline->locale('id')->translatedFormat('d M Y') }}</div>
                    </div>
                    <div class="d-flex gap-1">
                        <span class="badge text-bg-{{ $t->statusWarna() }}">{{ $t->statusLabel() }}</span>
                        <span class="badge text-bg-{{ $u['warna'] }}">{{ $u['label'] }}</span>
                    </div>
                </div></div>
            @empty
                <div class="text-muted text-center py-4">Mahasiswa ini belum punya tugas.</div>
            @endforelse
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100"><div class="card-body">
            <h5 class="mb-3">Mata Kuliah</h5>
            @forelse($matkul as $m)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div><span class="dot me-2" style="background: {{ $m->warna }}"></span><span class="fw-semibold">{{ $m->nama }}</span>
                        <div class="small text-muted ms-4">{{ $m->dosen ?: 'Dosen belum diisi' }} &middot; {{ $m->sks }} SKS</div></div>
                    <span class="badge text-bg-secondary">{{ $m->tasks_count }} tugas</span>
                </div>
            @empty
                <div class="text-muted text-center py-4">Belum ada mata kuliah.</div>
            @endforelse
        </div></div>
    </div>
</div>
@endsection
