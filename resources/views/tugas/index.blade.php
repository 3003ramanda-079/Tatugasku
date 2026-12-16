@extends('layouts.tugasku')
@section('title', 'Daftar Tugas')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-list-check text-primary me-1"></i> Daftar Tugas</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('tugas.export', request()->query()) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV</a>
        <a href="{{ route('tugas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Tugas</a>
    </div>
</div>

<div class="row g-3 mb-3">
    @foreach([['', 'Semua', $stat['total'], 'bg-g-blue', 'bi-collection'], ['belum', 'Belum', $stat['belum'], 'bg-g-gray', 'bi-circle'],
              ['proses', 'Proses', $stat['proses'], 'bg-g-purple', 'bi-hourglass-split'], ['selesai', 'Selesai', $stat['selesai'], 'bg-g-green', 'bi-check-circle'],
              ['terlambat', 'Terlambat', $stat['terlambat'], 'bg-g-red', 'bi-exclamation-triangle']] as [$val, $lbl, $n, $bg, $ic])
        <div class="col-6 col-md">
            <a href="{{ route('tugas.index', $val ? ['status' => $val] : []) }}" class="stat-card {{ $bg }} {{ request('status', '') === $val ? 'border border-3 border-white' : '' }}">
                <div class="num">{{ $n }}</div><div class="label">{{ $lbl }}</div><i class="bi {{ $ic }} stat-icon"></i>
            </a>
        </div>
    @endforeach
</div>

<div class="card mb-3"><div class="card-body">
    <form method="GET" action="{{ route('tugas.index') }}" class="row g-2">
        <div class="col-md-3"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul tugas..."></div>
        <div class="col-md-3">
            <select name="matkul" class="form-select"><option value="">Semua mata kuliah</option>
                @foreach($matkul as $m)<option value="{{ $m->id }}" @selected(request('matkul') == $m->id)>{{ $m->nama }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="prioritas" class="form-select"><option value="">Semua prioritas</option>
                @foreach(array_keys(\App\Models\Task::PRIORITAS) as $p)<option value="{{ $p }}" @selected(request('prioritas') === $p)>{{ ucfirst($p) }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select"><option value="">Semua status</option>
                @foreach(\App\Models\Task::STATUS as $k => [$l])<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach
                <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1"><button class="btn btn-primary flex-fill">Cari</button><a href="{{ route('tugas.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div></div>

<div class="card"><div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary"><tr>
                <th>Tugas</th><th>Mata Kuliah</th><th>Deadline</th><th>Prioritas</th><th>Status</th>
                @if(auth()->user()->isAdmin())<th>Pemilik</th>@endif
                <th style="min-width:170px">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($tasks as $t)
                @php($u = $t->urgensi())
                <tr class="{{ $t->status === 'selesai' ? 'opacity-50' : '' }}">
                    <td style="border-left: 5px solid {{ $t->mataKuliah->warna }}">
                        <a href="{{ route('tugas.show', $t) }}" class="fw-semibold text-body text-decoration-none {{ $t->status === 'selesai' ? 'text-decoration-line-through' : '' }}">{{ $t->judul }}</a>
                        @if($t->link)<a href="{{ $t->link }}" target="_blank" rel="noopener" class="ms-1" title="Buka link"><i class="bi bi-link-45deg"></i></a>@endif
                    </td>
                    <td><span class="dot me-1" style="background: {{ $t->mataKuliah->warna }}"></span>{{ $t->mataKuliah->nama }}</td>
                    <td>{{ $t->deadline->locale('id')->translatedFormat('d M Y') }}<div><span class="badge text-bg-{{ $u['warna'] }}">{{ $u['label'] }}</span></div></td>
                    <td><span class="badge text-bg-{{ $t->prioritasWarna() }}">{{ ucfirst($t->prioritas) }}</span></td>
                    <td><span class="badge text-bg-{{ $t->statusWarna() }}">{{ $t->statusLabel() }}</span></td>
                    @if(auth()->user()->isAdmin())<td>{{ $t->user->name }}</td>@endif
                    <td>
                        <div class="d-flex gap-1">
                            @if($t->status !== 'selesai')
                                <form action="{{ route('tugas.status', $t) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="selesai">
                                    <button class="btn btn-sm btn-success" title="Tandai selesai"><i class="bi bi-check-lg"></i></button></form>
                            @else
                                <form action="{{ route('tugas.status', $t) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="belum">
                                    <button class="btn btn-sm btn-secondary" title="Batalkan selesai"><i class="bi bi-arrow-counterclockwise"></i></button></form>
                            @endif
                            <a href="{{ route('tugas.edit', $t) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('tugas.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">
                    <img src="{{ asset('img/empty-tasks.svg') }}" alt="" style="max-width: 220px" class="img-fluid mb-2">
                    <div class="mb-3">Belum ada tugas yang cocok.</div>
                    @if($matkul->isEmpty())
                        <form method="POST" action="{{ route('data.contoh') }}" class="d-inline">@csrf<button class="btn btn-primary btn-sm"><i class="bi bi-magic"></i> Isi data contoh</button></form>
                        <a href="{{ route('matkul.create') }}" class="btn btn-outline-primary btn-sm">Tambah mata kuliah</a>
                    @else
                        <a href="{{ route('tugas.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah tugas</a>
                    @endif
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($tasks->hasPages())<div class="card-footer bg-transparent">{{ $tasks->links() }}</div>@endif
</div>
@endsection
