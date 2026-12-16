@extends('layouts.tugasku')
@section('title', 'Dashboard')

@push('styles')
<style>
    .btn-grad-ts { background: linear-gradient(90deg, #2563eb, #7c3aed); border: 0; color: #fff; font-weight: 600; }
    .btn-grad-ts:hover { color: #fff; filter: brightness(1.1); }
    .dash-banner { background: linear-gradient(120deg, #2563eb 0%, #7c3aed 60%, #db2777 100%); color: #fff; border-radius: 14px; position: relative; overflow: hidden; }
    .dash-banner .hero-img { position: absolute; right: 10px; bottom: -6px; height: 100%; max-height: 190px; pointer-events: none; }
    @media (max-width: 767.98px) { .dash-banner .hero-img { display: none; } }
    .dash-banner .isi { position: relative; z-index: 1; max-width: 560px; }
    .quote-card { background: linear-gradient(120deg, #fdf2f8, #eef2ff); border-left: 5px solid #7c3aed; }
    [data-bs-theme="dark"] .quote-card { background: linear-gradient(120deg, #2a1b3d, #1b2140); }
    .progress { height: 12px; border-radius: 8px; }
    #timer { font-size: 3rem; font-weight: 700; font-variant-numeric: tabular-nums; }
</style>
@endpush

@section('content')
@php
    $tanggal = now()->locale('id')->translatedFormat('l, d F Y');
    $jam = (int) now()->format('H');
    $sapa = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<div class="dash-banner shadow-sm p-4 mb-4" style="min-height: 170px">
  <div class="isi">
    <div class="small opacity-75">{{ $tanggal }}</div>
    <h3 class="mb-1">{{ $sapa }}, {{ auth()->user()->name }}! 👋</h3>
    <div class="opacity-75">
        @if($stat['terlambat'] > 0)
            Ada <b>{{ $stat['terlambat'] }}</b> tugas yang terlambat. Yuk selesaikan secepatnya!
        @elseif($stat['hari_ini'] > 0)
            Ada <b>{{ $stat['hari_ini'] }}</b> tugas dengan deadline hari ini.
        @else
            Tidak ada deadline mendesak hari ini. Pertahankan ritme belajarmu!
        @endif
    </div>
  </div>
    <img src="{{ asset('img/hero-dashboard.svg') }}" alt="" class="hero-img">
</div>

@if($stat['total'] === 0 && $stat['matkul'] === 0)
<div class="card mb-4"><div class="card-body text-center py-4">
    <img src="{{ asset('img/empty-tasks.svg') }}" alt="" style="max-width: 260px" class="img-fluid mb-3">
    <h4>Akunmu masih kosong</h4>
    <p class="text-muted mb-3">Mulai dengan menambahkan mata kuliah, atau isi otomatis dengan data contoh untuk melihat semua fitur.</p>
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <form method="POST" action="{{ route('data.contoh') }}">@csrf<button class="btn btn-grad-ts"><i class="bi bi-magic"></i> Isi data contoh</button></form>
        <a href="{{ route('matkul.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> Tambah mata kuliah</a>
    </div>
</div></div>
@endif

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <a href="{{ route('tugas.index') }}" class="stat-card bg-g-blue h-100">
            <div class="num">{{ $stat['total'] }}</div><div class="label">Total Tugas</div>
            <div class="sub">{{ $stat['selesai'] }} sudah selesai</div><i class="bi bi-journal-text stat-icon"></i>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('tugas.index', ['status' => 'proses']) }}" class="stat-card bg-g-purple h-100">
            <div class="num">{{ $stat['proses'] }}</div><div class="label">Sedang Dikerjakan</div>
            <div class="sub">{{ $stat['belum'] }} belum dimulai</div><i class="bi bi-hourglass-split stat-icon"></i>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('tugas.index', ['status' => 'terlambat']) }}" class="stat-card {{ $stat['terlambat'] > 0 ? 'bg-g-red' : 'bg-g-teal' }} h-100">
            <div class="num">{{ $stat['terlambat'] }}</div><div class="label">Tugas Terlambat</div>
            <div class="sub">{{ $stat['terlambat'] > 0 ? 'perlu segera dikerjakan' : 'semua aman' }}</div>
            <i class="bi {{ $stat['terlambat'] > 0 ? 'bi-exclamation-triangle' : 'bi-patch-check' }} stat-icon"></i>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('kalender') }}" class="stat-card bg-g-orange h-100">
            <div class="num">{{ $stat['minggu_ini'] }}</div><div class="label">Deadline 7 Hari ke Depan</div>
            <div class="sub">{{ $stat['hari_ini'] }} jatuh tempo hari ini</div><i class="bi bi-calendar-event stat-icon"></i>
        </a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between mb-2"><h5 class="mb-0">Progres Penyelesaian</h5><span class="fw-bold">{{ $stat['persen'] }}%</span></div>
            <div class="progress mb-4"><div class="progress-bar bg-success progress-bar-striped" style="width: {{ $stat['persen'] }}%"></div></div>
            <div class="row">
                <div class="col-md-6"><h6 class="text-muted">Tugas aktif per mata kuliah</h6><div style="height:220px"><canvas id="chartMatkul"></canvas></div></div>
                <div class="col-md-6"><h6 class="text-muted">Tugas selesai (6 minggu terakhir)</h6><div style="height:220px"><canvas id="chartMingguan"></canvas></div></div>
            </div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body text-center">
            <h5><i class="bi bi-stopwatch text-danger me-1"></i> Timer Fokus</h5>
            <div class="text-muted small mb-2" id="timerMode">Pomodoro &middot; 25 menit fokus</div>
            <div id="timer">25:00</div>
            <div class="d-flex justify-content-center gap-2 mt-3">
                <button class="btn btn-success" id="tStart"><i class="bi bi-play-fill"></i> Mulai</button>
                <button class="btn btn-outline-secondary" id="tReset"><i class="bi bi-arrow-counterclockwise"></i></button>
            </div>
            <div class="btn-group btn-group-sm mt-3">
                <button class="btn btn-outline-primary active" data-menit="25">Fokus 25</button>
                <button class="btn btn-outline-primary" data-menit="5">Istirahat 5</button>
                <button class="btn btn-outline-primary" data-menit="15">Panjang 15</button>
            </div>
        </div></div>
    </div>
</div>

@php
    $kutipan = [['Mulai dari yang kecil, selesaikan satu tugas hari ini.', 'Tips produktif'], ['Disiplin adalah jembatan antara target dan hasil.', 'Jim Rohn'], ['Jangan menunggu mood, buat jadwalnya.', 'Tips produktif'], ['Satu langkah kecil setiap hari lebih baik daripada lari sekali lalu berhenti.', 'Pepatah'], ['Kerjakan tugas tersulit lebih dulu, sisanya akan terasa ringan.', 'Brian Tracy']];
    $k = $kutipan[now()->dayOfYear % count($kutipan)];
@endphp
<div class="card quote-card mb-3"><div class="card-body d-flex align-items-center gap-3">
    <i class="bi bi-quote fs-1 text-primary"></i>
    <div><div class="fw-semibold">{{ $k[0] }}</div><div class="small text-muted">{{ $k[1] }}</div></div>
</div></div>

<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Deadline Terdekat</h5>
        <a href="{{ route('tugas.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah Tugas</a>
    </div>
    @forelse($terdekat as $t)
        @php($u = $t->urgensi())
        <div class="card matkul-strip mb-2" style="--c: {{ $t->mataKuliah->warna }}"><div class="card-body py-2 d-flex flex-wrap align-items-center gap-2 justify-content-between">
            <div>
                <a href="{{ route('tugas.show', $t) }}" class="fw-semibold text-body text-decoration-none">{{ $t->judul }}</a>
                <div class="small text-muted">{{ $t->mataKuliah->nama }} &middot; {{ $t->deadline->locale('id')->translatedFormat('d M Y') }}</div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge text-bg-{{ $t->prioritasWarna() }}">{{ ucfirst($t->prioritas) }}</span>
                <span class="badge text-bg-{{ $u['warna'] }}">{{ $u['label'] }}</span>
                <form action="{{ route('tugas.status', $t) }}" method="POST">@csrf @method('PATCH')
                    <input type="hidden" name="status" value="selesai">
                    <button class="btn btn-sm btn-outline-success" title="Tandai selesai"><i class="bi bi-check-lg"></i></button>
                </form>
            </div>
        </div></div>
    @empty
        <div class="text-center text-muted py-4"><i class="bi bi-emoji-smile fs-1"></i><div>Tidak ada tugas aktif. Santai dulu! 🎉</div></div>
    @endforelse
</div></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('chartMatkul'), {
        type: 'doughnut',
        data: { labels: @json($perMatkul->pluck('nama')),
                datasets: [{ data: @json($perMatkul->pluck('tasks_count')), backgroundColor: @json($perMatkul->pluck('warna')), borderWidth: 0 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10 } } } }
    });
    new Chart(document.getElementById('chartMingguan'), {
        type: 'bar',
        data: { labels: @json(collect($mingguan)->pluck('label')),
                datasets: [{ label: 'Selesai', data: @json(collect($mingguan)->pluck('nilai')), backgroundColor: '#7c3aed', borderRadius: 6 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    // Timer fokus (Pomodoro)
    (function () {
        let menit = 25, sisa = menit * 60, jalan = null;
        const el = document.getElementById('timer'), btn = document.getElementById('tStart');
        const tampil = () => el.textContent = String(Math.floor(sisa / 60)).padStart(2, '0') + ':' + String(sisa % 60).padStart(2, '0');
        const henti = () => { clearInterval(jalan); jalan = null; btn.innerHTML = '<i class="bi bi-play-fill"></i> Mulai'; };
        btn.onclick = () => {
            if (jalan) return henti();
            btn.innerHTML = '<i class="bi bi-pause-fill"></i> Jeda';
            jalan = setInterval(() => { sisa--; tampil(); if (sisa <= 0) { henti(); document.title = '⏰ Waktu habis! - TugasKu'; alert('Waktu habis! Ambil napas sejenak.'); } }, 1000);
        };
        document.getElementById('tReset').onclick = () => { henti(); sisa = menit * 60; tampil(); };
        document.querySelectorAll('[data-menit]').forEach(b => b.onclick = () => {
            document.querySelectorAll('[data-menit]').forEach(x => x.classList.remove('active')); b.classList.add('active');
            menit = +b.dataset.menit; henti(); sisa = menit * 60; tampil();
            document.getElementById('timerMode').textContent = b.textContent.trim() + ' menit';
        });
    })();
</script>
@endpush
