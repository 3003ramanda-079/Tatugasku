@extends('layouts.tugasku')
@section('title', $task->judul)

@section('content')
@php($u = $task->urgensi())
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0">Detail Tugas</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('tugas.edit', $task) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
        <a href="{{ route('tugas.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card matkul-strip" style="--c: {{ $task->mataKuliah->warna }}"><div class="card-body">
            <div class="text-muted"><span class="dot me-1" style="background: {{ $task->mataKuliah->warna }}"></span>{{ $task->mataKuliah->nama }}</div>
            <h3 class="mt-1">{{ $task->judul }}</h3>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge text-bg-{{ $task->statusWarna() }}">{{ $task->statusLabel() }}</span>
                <span class="badge text-bg-{{ $task->prioritasWarna() }}">Prioritas {{ ucfirst($task->prioritas) }}</span>
                <span class="badge text-bg-{{ $u['warna'] }}">{{ $u['label'] }}</span>
            </div>
            <p style="white-space: pre-line">{{ $task->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
            @if($task->link)<a href="{{ $task->link }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm"><i class="bi bi-box-arrow-up-right"></i> Buka link referensi</a>@endif
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body">
            <h6 class="text-muted">Informasi</h6>
            <div class="mb-2"><i class="bi bi-calendar-event me-2"></i>{{ $task->deadline->locale('id')->translatedFormat('l, d F Y') }}</div>
            <div class="mb-2"><i class="bi bi-person me-2"></i>{{ $task->user->name }}</div>
            @if($task->selesai_pada)<div class="text-success"><i class="bi bi-check-circle me-2"></i>Selesai {{ $task->selesai_pada->locale('id')->translatedFormat('d M Y, H:i') }}</div>@endif
        </div></div>
        <div class="card mb-3"><div class="card-body">
            <h6 class="text-muted">Ubah Status</h6>
            <form method="POST" action="{{ route('tugas.status', $task) }}" class="d-grid gap-2">@csrf @method('PATCH')
                @foreach(\App\Models\Task::STATUS as $k => [$l, $w])
                    <button name="status" value="{{ $k }}" class="btn btn-{{ $task->status === $k ? '' : 'outline-' }}{{ $w }}">{{ $l }}</button>
                @endforeach
            </form>
        </div></div>
        <div class="card"><div class="card-body">
            <h6 class="text-muted">Pengingat</h6>
            @forelse($task->reminders as $r)
                <div class="d-flex justify-content-between small py-1"><span><i class="bi bi-bell me-1"></i>{{ $r->jenis }}</span>
                    <span class="{{ $r->sudah_dikirim ? 'text-success' : 'text-muted' }}">{{ $r->tanggal_kirim->format('d/m/Y') }} {{ $r->sudah_dikirim ? '✔' : '' }}</span></div>
            @empty<div class="small text-muted">Tidak ada pengingat aktif.</div>@endforelse
        </div></div>
    </div>
</div>
@endsection
