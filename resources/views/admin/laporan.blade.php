@extends('layouts.tugasku')
@section('title', 'Laporan Mahasiswa')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h3 class="page-title mb-0"><i class="bi bi-bar-chart-line text-primary me-1"></i> Laporan Mahasiswa</h3>
        <div class="text-muted small">Rekap penyelesaian tugas setiap mahasiswa.</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.laporan.pdf', request()->query()) }}" class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf"></i> Download PDF
    </a>
    <a href="{{ route('admin.laporan.export') }}" class="btn btn-outline-success">
        <i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV
    </a>
</div>
</div>

<div class="card mb-3"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-6"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email mahasiswa..."></div>
        <div class="col-auto"><button class="btn btn-primary">Cari</button> <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div></div>

<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-primary"><tr><th>Mahasiswa</th><th class="text-center">Total</th><th class="text-center">Belum</th><th class="text-center">Proses</th><th class="text-center">Selesai</th><th class="text-center">Terlambat</th><th style="min-width:170px">Penyelesaian</th><th></th></tr></thead>
        <tbody>
        @forelse($ringkasan as $u)
            <tr>
                <td><div class="d-flex align-items-center gap-2">
                    @if($u->fotoUrl())<img src="{{ $u->fotoUrl() }}" class="avatar avatar-sm" alt="">@else<span class="avatar avatar-sm">{{ $u->inisial() }}</span>@endif
                    <div><div class="fw-semibold lh-1">{{ $u->name }}</div><small class="text-muted">{{ $u->email }}</small></div>
                    @unless($u->is_active)<span class="badge text-bg-secondary">Nonaktif</span>@endunless
                </div></td>
                <td class="text-center fw-semibold">{{ $u->tugas_total }}</td>
                <td class="text-center">{{ $u->tugas_belum }}</td>
                <td class="text-center">{{ $u->tugas_proses }}</td>
                <td class="text-center">{{ $u->tugas_selesai }}</td>
                <td class="text-center">@if($u->tugas_terlambat > 0)<span class="badge text-bg-danger">{{ $u->tugas_terlambat }}</span>@else<span class="text-muted">0</span>@endif</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress flex-grow-1" style="height:8px"><div class="progress-bar bg-success" style="width: {{ $u->persen }}%"></div></div>
                        <small class="fw-semibold">{{ $u->persen }}%</small>
                    </div>
                </td>
                <td><a href="{{ route('admin.mahasiswa', $u) }}" class="btn btn-sm btn-info text-white" title="Detail"><i class="bi bi-eye"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted py-5"><i class="bi bi-people fs-1"></i><div>Belum ada mahasiswa.</div></td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
