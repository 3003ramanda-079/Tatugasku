@extends('layouts.tugasku')
@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .admin-banner { background: linear-gradient(120deg, #0f172a 0%, #4338ca 55%, #7c3aed 100%); color: #fff; border-radius: 14px; position: relative; overflow: hidden; }
    .admin-banner .bg-icon { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); font-size: 7rem; opacity: .14; }
    .progress { height: 12px; border-radius: 8px; }
</style>
@endpush

@section('content')
@php
    $jam = (int) now()->format('H');
    $sapa = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<div class="admin-banner shadow-sm p-4 mb-4">
    <i class="bi bi-shield-check bg-icon"></i>
    <div class="small opacity-75">{{ now()->locale('id')->translatedFormat('l, d F Y') }} &middot; Panel Administrator</div>
    <h3 class="mb-1">{{ $sapa }}, {{ auth()->user()->name }}!</h3>
    <div class="opacity-75">
        @if($stat['terlambat'] > 0)
            Ada <b>{{ $stat['terlambat'] }}</b> tugas mahasiswa yang melewati deadline.
        @else
            Semua tugas mahasiswa masih aman dari keterlambatan.
        @endif
        <b>{{ $stat['baru'] }}</b> tugas baru dibuat dalam 7 hari terakhir.
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <a href="{{ route('users.index', ['role' => 'user']) }}" class="stat-card bg-g-blue h-100">
            <div class="num">{{ $stat['mahasiswa'] }}</div><div class="label">Mahasiswa</div>
            <div class="sub">{{ $stat['aktif'] }} aktif &middot; {{ $stat['nonaktif'] }} nonaktif</div><i class="bi bi-people stat-icon"></i>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.tugas') }}" class="stat-card bg-g-purple h-100">
            <div class="num">{{ $stat['tugas'] }}</div><div class="label">Total Tugas</div>
            <div class="sub">{{ $stat['selesai'] }} selesai &middot; {{ $stat['proses'] }} proses</div><i class="bi bi-journal-text stat-icon"></i>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.tugas', ['status' => 'terlambat']) }}" class="stat-card {{ $stat['terlambat'] > 0 ? 'bg-g-red' : 'bg-g-teal' }} h-100">
            <div class="num">{{ $stat['terlambat'] }}</div><div class="label">Tugas Terlambat</div>
            <div class="sub">{{ $stat['terlambat'] > 0 ? 'perlu dipantau' : 'semua aman' }}</div>
            <i class="bi {{ $stat['terlambat'] > 0 ? 'bi-exclamation-triangle' : 'bi-patch-check' }} stat-icon"></i>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.matkul') }}" class="stat-card bg-g-orange h-100">
            <div class="num">{{ $stat['matkul'] }}</div><div class="label">Mata Kuliah</div>
            <div class="sub">dari seluruh mahasiswa</div><i class="bi bi-book stat-icon"></i>
        </a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between mb-2"><h5 class="mb-0">Penyelesaian Tugas Keseluruhan</h5><span class="fw-bold">{{ $stat['persen'] }}%</span></div>
            <div class="progress mb-4"><div class="progress-bar bg-success progress-bar-striped" style="width: {{ $stat['persen'] }}%"></div></div>
            <div class="row">
                <div class="col-md-6"><h6 class="text-muted">Komposisi status tugas</h6><div style="height:220px"><canvas id="chartStatus"></canvas></div></div>
                <div class="col-md-6"><h6 class="text-muted">Tugas selesai (6 minggu terakhir)</h6><div style="height:220px"><canvas id="chartMingguan"></canvas></div></div>
            </div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h5 class="mb-3"><i class="bi bi-lightning-charge text-warning me-1"></i> Akses Cepat</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Tambah Akun</a>
                <a href="{{ route('admin.laporan') }}" class="btn btn-outline-primary"><i class="bi bi-bar-chart-line"></i> Laporan Mahasiswa</a>
                <a href="{{ route('admin.tugas', ['status' => 'terlambat']) }}" class="btn btn-outline-danger"><i class="bi bi-exclamation-triangle"></i> Tugas Terlambat</a>
                <a href="{{ route('admin.tugas.export') }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-spreadsheet"></i> Ekspor Semua Tugas (CSV)</a>
            </div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h5 class="mb-3"><i class="bi bi-trophy text-warning me-1"></i> Penyelesaian Tertinggi</h5>
            @forelse($peringkat as $u)
                <a href="{{ route('admin.mahasiswa', $u) }}" class="text-decoration-none text-body d-block mb-3">
                    <div class="d-flex justify-content-between small"><span class="fw-semibold">{{ $u->name }}</span><span>{{ $u->tugas_selesai }}/{{ $u->tugas_total }} &middot; {{ $u->persen }}%</span></div>
                    <div class="progress mt-1" style="height:8px"><div class="progress-bar bg-success" style="width: {{ $u->persen }}%"></div></div>
                </a>
            @empty
                <div class="text-muted small">Belum ada data tugas.</div>
            @endforelse
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h5 class="mb-3"><i class="bi bi-exclamation-triangle text-danger me-1"></i> Perlu Perhatian</h5>
            @forelse($perhatian as $u)
                <a href="{{ route('admin.tugas', ['user' => $u->id, 'status' => 'terlambat']) }}" class="d-flex justify-content-between align-items-center text-decoration-none text-body mb-2">
                    <span>{{ $u->name }}<span class="d-block small text-muted">{{ $u->email }}</span></span>
                    <span class="badge text-bg-danger">{{ $u->tugas_terlambat }} terlambat</span>
                </a>
            @empty
                <div class="text-muted small">Tidak ada mahasiswa dengan tugas terlambat.</div>
            @endforelse
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h5 class="mb-3"><i class="bi bi-person-plus text-primary me-1"></i> Mahasiswa Terbaru</h5>
            @forelse($terbaru as $u)
                <div class="d-flex align-items-center gap-2 mb-2">
                    @if($u->fotoUrl())<img src="{{ $u->fotoUrl() }}" class="avatar avatar-sm" alt="">@else<span class="avatar avatar-sm">{{ $u->inisial() }}</span>@endif
                    <div class="flex-grow-1"><div class="fw-semibold lh-1">{{ $u->name }}</div><small class="text-muted">{{ $u->created_at->locale('id')->diffForHumans() }}</small></div>
                    <span class="badge {{ $u->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
            @empty
                <div class="text-muted small">Belum ada mahasiswa terdaftar.</div>
            @endforelse
        </div></div>
    </div>
</div>

<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Aktivitas Tugas Terbaru</h5>
        <a href="{{ route('admin.tugas') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary"><tr><th>Tugas</th><th>Mahasiswa</th><th>Mata Kuliah</th><th>Deadline</th><th>Status</th><th>Diperbarui</th></tr></thead>
            <tbody>
            @forelse($aktivitas as $t)
                <tr>
                    <td style="border-left: 5px solid {{ $t->mataKuliah->warna }}"><a href="{{ route('tugas.show', $t) }}" class="fw-semibold text-body text-decoration-none">{{ $t->judul }}</a></td>
                    <td>{{ $t->user->name }}</td>
                    <td>{{ $t->mataKuliah->nama }}</td>
                    <td>{{ $t->deadline->locale('id')->translatedFormat('d M Y') }}</td>
                    <td><span class="badge text-bg-{{ $t->statusWarna() }}">{{ $t->statusLabel() }}</span></td>
                    <td class="text-muted small">{{ $t->updated_at->locale('id')->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada aktivitas tugas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: { labels: ['Belum', 'Proses', 'Selesai'],
                datasets: [{ data: [{{ $stat['belum'] }}, {{ $stat['proses'] }}, {{ $stat['selesai'] }}], backgroundColor: ['#94a3b8', '#7c3aed', '#16a34a'], borderWidth: 0 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10 } } } }
    });
    new Chart(document.getElementById('chartMingguan'), {
        type: 'bar',
        data: { labels: @json(collect($mingguan)->pluck('label')),
                datasets: [{ label: 'Selesai', data: @json(collect($mingguan)->pluck('nilai')), backgroundColor: '#4338ca', borderRadius: 6 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
@endpush
