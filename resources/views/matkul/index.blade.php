@extends('layouts.tugasku')
@section('title', 'Mata Kuliah')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-book text-primary me-1"></i> Mata Kuliah</h3>
    <a href="{{ route('matkul.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Mata Kuliah</a>
</div>

<div class="row g-3">
@forelse($daftar as $m)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100 overflow-hidden">
            <div style="background: {{ $m->warna }}; height: 8px"></div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        @if($m->kode)<span class="badge" style="background: {{ $m->warna }}">{{ $m->kode }}</span>@endif
                        <h5 class="mt-1 mb-0">{{ $m->nama }}</h5>
                        <div class="text-muted small"><i class="bi bi-person-badge me-1"></i>{{ $m->dosen ?: 'Dosen belum diisi' }}</div>
                    </div>
                    <span class="badge text-bg-light border">{{ $m->sks }} SKS</span>
                </div>
                <div class="small mt-3 d-flex flex-wrap gap-3 text-muted">
                    @if($m->semester)<span><i class="bi bi-mortarboard me-1"></i>Semester {{ $m->semester }}</span>@endif
                    @if($m->hari)<span><i class="bi bi-clock me-1"></i>{{ $m->hari }} {{ $m->jam }}</span>@endif
                    @if(auth()->user()->isAdmin())<span><i class="bi bi-person me-1"></i>{{ $m->user->name }}</span>@endif
                </div>
                <div class="mt-3">
                    <span class="badge text-bg-primary">{{ $m->aktif_count }} tugas aktif</span>
                    <span class="badge text-bg-secondary">{{ $m->tasks_count }} total</span>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex gap-1">
                <a href="{{ route('tugas.index', ['matkul' => $m->id]) }}" class="btn btn-sm btn-outline-primary flex-fill">Lihat Tugas</a>
                <a href="{{ route('matkul.edit', $m) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('matkul.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus mata kuliah ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
            </div>
        </div>
    </div>
@empty
    <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">
        <img src="{{ asset('img/empty-tasks.svg') }}" alt="" style="max-width: 220px" class="img-fluid mb-2">
        <div class="mb-3">Belum ada mata kuliah. Tambahkan yang pertama!</div>
        <form method="POST" action="{{ route('data.contoh') }}" class="d-inline">@csrf<button class="btn btn-primary btn-sm"><i class="bi bi-magic"></i> Isi data contoh</button></form>
        <a href="{{ route('matkul.create') }}" class="btn btn-outline-primary btn-sm">Tambah mata kuliah</a></div></div></div>
@endforelse
</div>
@endsection
