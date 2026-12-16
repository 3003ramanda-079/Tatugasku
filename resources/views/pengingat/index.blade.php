@extends('layouts.tugasku')
@section('title', 'Pengingat')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-bell text-warning me-1"></i> Pengingat</h3>
    @if($jatuhTempo->isNotEmpty())
        <form method="POST" action="{{ route('pengingat.semua') }}">@csrf @method('PATCH')
            <button class="btn btn-outline-success"><i class="bi bi-check2-all"></i> Tandai semua sudah dibaca</button></form>
    @endif
</div>
<p class="text-muted">Pengingat dibuat otomatis untuk setiap tugas: <b>H-3</b>, <b>H-1</b>, dan <b>hari-H</b> deadline.</p>

<div class="card mb-3 border-start border-warning border-4"><div class="card-body">
    <h5><i class="bi bi-exclamation-circle text-warning me-1"></i> Perlu Perhatian ({{ $jatuhTempo->count() }})</h5>
    @forelse($jatuhTempo as $r)
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 border-top">
            <div>
                <span class="badge text-bg-warning me-1">{{ $r->jenis }}</span>
                <a href="{{ route('tugas.show', $r->task) }}" class="fw-semibold text-body text-decoration-none">{{ $r->task->judul }}</a>
                <div class="small text-muted"><span class="dot me-1" style="background: {{ $r->task->mataKuliah->warna }}"></span>{{ $r->task->mataKuliah->nama }}
                    &middot; deadline {{ $r->task->deadline->locale('id')->translatedFormat('d M Y') }}
                    <span class="badge text-bg-{{ $r->task->urgensi()['warna'] }}">{{ $r->task->urgensi()['label'] }}</span></div>
            </div>
            <form method="POST" action="{{ route('pengingat.tandai', $r) }}">@csrf @method('PATCH')
                <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Sudah dibaca</button></form>
        </div>
    @empty
        <div class="text-muted py-3"><i class="bi bi-emoji-smile me-1"></i>Tidak ada pengingat baru. Kerja bagus!</div>
    @endforelse
</div></div>

<div class="card"><div class="card-body">
    <h5><i class="bi bi-clock-history text-primary me-1"></i> Akan Datang</h5>
    @forelse($mendatang as $r)
        <div class="d-flex justify-content-between py-2 border-top">
            <div><span class="badge text-bg-info me-1">{{ $r->jenis }}</span>{{ $r->task->judul }}
                <span class="small text-muted">&middot; {{ $r->task->mataKuliah->nama }}</span></div>
            <span class="text-muted small">{{ $r->tanggal_kirim->locale('id')->translatedFormat('d M Y') }}</span>
        </div>
    @empty
        <div class="text-muted py-3">Belum ada pengingat terjadwal.</div>
    @endforelse
</div></div>
@endsection
