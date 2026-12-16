@extends('layouts.tugasku')
@section('title', 'Semua Mata Kuliah')

@section('content')
<div class="mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-book text-primary me-1"></i> Semua Mata Kuliah</h3>
    <div class="text-muted small">Mata kuliah yang dibuat oleh seluruh mahasiswa.</div>
    <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="{{ route('admin.matkul.pdf', request()->query()) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i> Download PDF
        </a>
        <a href="{{ route('admin.matkul.export', request()->query()) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
        </a>
    </div>
</div>

<div class="card mb-3"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, kode, atau dosen..."></div>
        <div class="col-md-4">
            <select name="user" class="form-select"><option value="">Semua mahasiswa</option>
                @foreach($mahasiswa as $m)<option value="{{ $m->id }}" @selected(request('user') == $m->id)>{{ $m->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary">Cari</button> <a href="{{ route('admin.matkul') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div></div>

<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-primary"><tr><th>Mata Kuliah</th><th>Kode</th><th>Dosen</th><th>SKS</th><th>Semester</th><th>Jadwal</th><th>Mahasiswa</th><th>Tugas</th></tr></thead>
        <tbody>
        @forelse($matkul as $m)
            <tr>
                <td style="border-left: 5px solid {{ $m->warna }}" class="fw-semibold">{{ $m->nama }}</td>
                <td>{{ $m->kode ?: '-' }}</td>
                <td>{{ $m->dosen ?: '-' }}</td>
                <td>{{ $m->sks }}</td>
                <td>{{ $m->semester ?: '-' }}</td>
                <td>{{ $m->hari ? $m->hari.($m->jam ? ', '.$m->jam : '') : '-' }}</td>
                <td><a href="{{ route('admin.mahasiswa', $m->user) }}" class="text-decoration-none">{{ $m->user->name }}</a></td>
                <td><span class="badge text-bg-secondary">{{ $m->tasks_count }}</span></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted py-5"><i class="bi bi-inbox fs-1"></i><div>Belum ada mata kuliah.</div></td></tr>
        @endforelse
        </tbody>
    </table>
</div>@if($matkul->hasPages())<div class="card-footer bg-transparent">{{ $matkul->links() }}</div>@endif</div>
@endsection
