@extends('layouts.tugasku')
@section('title', $task->exists ? 'Edit Tugas' : 'Tambah Tugas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0">{{ $task->exists ? 'Edit Tugas' : 'Tambah Tugas Baru' }}</h3>
    <a href="{{ route('tugas.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@if($matkul->isEmpty())
    <div class="alert alert-warning">Anda belum punya mata kuliah. <a href="{{ route('matkul.create') }}" class="alert-link">Tambahkan mata kuliah</a> terlebih dahulu.</div>
@endif

<div class="card"><div class="card-body">
    <form method="POST" action="{{ $task->exists ? route('tugas.update', $task) : route('tugas.store') }}" class="row g-3">
        @csrf
        @if($task->exists) @method('PUT') @endif

        <div class="col-md-8">
            <label class="form-label fw-semibold">Judul Tugas</label>
            <input type="text" name="judul" value="{{ old('judul', $task->judul) }}" class="form-control" placeholder="Contoh: Makalah ekosistem startup" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Mata Kuliah</label>
            <select name="matkul_id" class="form-select" required>
                <option value="">-- pilih --</option>
                @foreach($matkul as $m)<option value="{{ $m->id }}" @selected(old('matkul_id', $task->matkul_id) == $m->id)>{{ $m->nama }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Deadline</label>
            <input type="date" name="deadline" value="{{ old('deadline', optional($task->deadline)->format('Y-m-d')) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Prioritas</label>
            <select name="prioritas" class="form-select">
                @foreach(['rendah' => '🟢 Rendah', 'sedang' => '🟡 Sedang', 'tinggi' => '🔴 Tinggi'] as $k => $l)<option value="{{ $k }}" @selected(old('prioritas', $task->prioritas) === $k)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
                @foreach(\App\Models\Task::STATUS as $k => [$l])<option value="{{ $k }}" @selected(old('status', $task->status) === $k)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Link Referensi <span class="text-muted fw-normal">(opsional: Drive, e-learning, dll.)</span></label>
            <input type="url" name="link" value="{{ old('link', $task->link) }}" class="form-control" placeholder="https://...">
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control" placeholder="Catatan tambahan...">{{ old('deskripsi', $task->deskripsi) }}</textarea>
        </div>
        <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
    </form>
</div></div>
@endsection
