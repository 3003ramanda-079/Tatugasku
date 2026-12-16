<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
    <title>@yield('title', 'TugasKu') - TugasKu</title>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('tema') || 'light');</script>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-w: 255px; --bg: #f1f4fb; }
        [data-bs-theme="dark"] { --bg: #0f1420; }
        body { font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif; background: var(--bg); }
        .card { border: 0; border-radius: 12px; box-shadow: 0 1px 3px rgba(16,24,40,.08); }
        [data-bs-theme="dark"] .card, [data-bs-theme="dark"] .topbar { background: #171d2c; }

        /* Sidebar */
        .sidebar { position: fixed; inset: 0 auto 0 0; width: var(--sidebar-w); overflow-y: auto; z-index: 1040;
                   background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%); color: #cbd5e1; transition: transform .2s ease; }
        .sidebar .brand { display: flex; align-items: center; justify-content: center; gap: .55rem; padding: 1.1rem;
                          color: #fff; font-weight: 700; font-size: 1.25rem; text-decoration: none; border-bottom: 1px solid rgba(255,255,255,.08); }
        .sidebar .brand .logo { width: 34px; height: 34px; border-radius: 9px; display: grid; place-items: center;
                                background: linear-gradient(135deg, #3b82f6, #a855f7); }
        .sidebar .user-card { display: flex; align-items: center; gap: .75rem; padding: 1rem; border-bottom: 1px solid rgba(255,255,255,.08); }
        .sidebar .name { color: #fff; font-weight: 600; line-height: 1.1; word-break: break-word; }
        .sidebar .role { font-size: .72rem; }
        .avatar { border-radius: 50%; object-fit: cover; flex-shrink: 0; display: grid; place-items: center; color: #fff; font-weight: 700;
                  background: linear-gradient(135deg, #f97316, #ec4899); }
        .avatar-lg { width: 46px; height: 46px; border: 2px solid rgba(255,255,255,.25); font-size: 1.1rem; }
        .avatar-sm { width: 30px; height: 30px; font-size: .85rem; }
        .sidebar .nav-heading { font-size: .65rem; letter-spacing: .09em; text-transform: uppercase; color: #818cf8; padding: 1rem 1rem .35rem; font-weight: 700; }
        .sidebar .nav-link { color: #cbd5e1; border-radius: 8px; margin: 2px 10px; padding: .55rem .75rem; display: flex; gap: .65rem; align-items: center; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar .nav-link.active { background: linear-gradient(90deg, #2563eb, #7c3aed); color: #fff; box-shadow: 0 4px 12px rgba(79,70,229,.4); }
        .sidebar .nav-link .bi { width: 1.2rem; text-align: center; }

        /* Konten */
        .main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background: #fff; border-bottom: 1px solid var(--bs-border-color); padding: .6rem 1.25rem; display: flex; align-items: center;
                  justify-content: space-between; position: sticky; top: 0; z-index: 1030; }
        .content-wrapper { flex: 1; }
        @media (max-width: 991.98px) { .sidebar { transform: translateX(-100%); } .sidebar.show { transform: none; } .main { margin-left: 0; } }

        /* Kartu statistik */
        .stat-card { display: block; position: relative; overflow: hidden; border-radius: 12px; color: #fff; padding: 1rem 1.1rem; text-decoration: none;
                     box-shadow: 0 4px 12px rgba(0,0,0,.12); transition: transform .12s ease, box-shadow .12s ease; }
        .stat-card:hover { color: #fff; transform: translateY(-3px); box-shadow: 0 8px 18px rgba(0,0,0,.2); }
        .stat-card .num { font-size: 2.1rem; font-weight: 700; line-height: 1.1; }
        .stat-card .label { font-weight: 600; }
        .stat-card .sub { font-size: .78rem; opacity: .88; }
        .stat-card .stat-icon { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 3.6rem; opacity: .22; }
        .bg-g-blue   { background: linear-gradient(135deg, #2563eb, #38bdf8); }
        .bg-g-purple { background: linear-gradient(135deg, #7c3aed, #c084fc); }
        .bg-g-green  { background: linear-gradient(135deg, #059669, #34d399); }
        .bg-g-orange { background: linear-gradient(135deg, #ea580c, #fbbf24); }
        .bg-g-red    { background: linear-gradient(135deg, #dc2626, #fb7185); }
        .bg-g-teal   { background: linear-gradient(135deg, #0d9488, #2dd4bf); }
        .bg-g-gray   { background: linear-gradient(135deg, #475569, #94a3b8); }
        .dot { display: inline-block; width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0; }
        .matkul-strip { border-left: 5px solid var(--c, #2563eb); }
        .page-title { font-weight: 700; }
        .table > :not(caption) > * > * { padding: .7rem .75rem; }
    </style>
    @stack('styles')
</head>
<body>
    @php($user = auth()->user())

    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ $user->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"><span class="logo"><i class="bi bi-journal-check"></i></span> TugasKu</a>

        <div class="user-card">
            @if($user->fotoUrl())
                <img src="{{ $user->fotoUrl() }}" alt="{{ $user->name }}" class="avatar avatar-lg">
            @else
                <div class="avatar avatar-lg">{{ $user->inisial() }}</div>
            @endif
            <div>
                <div class="name">{{ $user->name }}</div>
                <div class="role"><span class="badge {{ $user->isAdmin() ? 'text-bg-danger' : 'text-bg-info' }}">{{ ucfirst($user->role) }}</span></div>
            </div>
        </div>

        <nav class="nav flex-column pb-4">
            @if($user->isAdmin())
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Admin</a>

            <div class="nav-heading">Pemantauan</div>
            <a class="nav-link {{ request()->routeIs('admin.tugas*') ? 'active' : '' }}" href="{{ route('admin.tugas') }}"><i class="bi bi-list-check"></i> Semua Tugas</a>
            <a class="nav-link {{ request()->routeIs('admin.matkul') ? 'active' : '' }}" href="{{ route('admin.matkul') }}"><i class="bi bi-book"></i> Semua Mata Kuliah</a>
            <a class="nav-link {{ request()->routeIs('admin.laporan*', 'admin.mahasiswa') ? 'active' : '' }}" href="{{ route('admin.laporan') }}"><i class="bi bi-bar-chart-line"></i> Laporan Mahasiswa</a>

            <a class="nav-link {{ request()->routeIs('admin.whatsapp.*') ? 'active' : '' }}" href="{{ route('admin.whatsapp.index') }}"><i class="bi bi-whatsapp"></i> Notifikasi WhatsApp</a>

            <div class="nav-heading">Pengaturan Sistem</div>
            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-gear"></i> Manajemen User</a>

            @else
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

            <div class="nav-heading">Tugas Kuliah</div>
            <a class="nav-link {{ request()->routeIs('tugas.*') ? 'active' : '' }}" href="{{ route('tugas.index') }}"><i class="bi bi-list-check"></i> Daftar Tugas</a>
            <a class="nav-link {{ request()->routeIs('kalender*') ? 'active' : '' }}" href="{{ route('kalender') }}"><i class="bi bi-calendar-week"></i> Kalender Deadline</a>
            <a class="nav-link {{ request()->routeIs('matkul.*') ? 'active' : '' }}" href="{{ route('matkul.index') }}"><i class="bi bi-book"></i> Mata Kuliah</a>
            <a class="nav-link {{ request()->routeIs('pengingat.*') ? 'active' : '' }}" href="{{ route('pengingat.index') }}">
                <i class="bi bi-bell"></i> Pengingat
                @if($notifJumlah > 0)<span class="badge text-bg-warning ms-auto">{{ $notifJumlah }}</span>@endif
            </a>

            @endif

            <div class="nav-heading">Akun</div>
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="bi bi-person-circle"></i> Profil Saya</a>
        </nav>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="btn btn-link text-body p-0 fs-4" type="button" id="sidebarToggle" aria-label="Buka/tutup menu"><i class="bi bi-list"></i></button>

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary rounded-circle" id="temaToggle" type="button" title="Ganti tema"><i class="bi bi-moon-stars"></i></button>

                @unless($user->isAdmin())
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary rounded-circle position-relative" data-bs-toggle="dropdown" aria-expanded="false" title="Pengingat">
                        <i class="bi bi-bell"></i>
                        @if($notifJumlah > 0)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $notifJumlah }}</span>@endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-0" style="min-width: 300px">
                        <div class="px-3 py-2 fw-semibold border-bottom">Pengingat Hari Ini</div>
                        @forelse($notifDaftar as $n)
                            <a href="{{ route('tugas.show', $n->task) }}" class="dropdown-item py-2">
                                <div class="small text-muted"><span class="dot me-1" style="background: {{ $n->task->mataKuliah->warna }}"></span>{{ $n->task->mataKuliah->nama }} &middot; {{ $n->jenis }}</div>
                                <div class="text-truncate">{{ $n->task->judul }}</div>
                            </a>
                        @empty
                            <div class="px-3 py-3 text-muted small">Tidak ada pengingat baru.</div>
                        @endforelse
                        <a href="{{ route('pengingat.index') }}" class="dropdown-item text-center small border-top py-2">Lihat semua</a>
                    </div>
                </div>
                @endunless

                <div class="dropdown">
                    <a href="#" class="text-body text-decoration-none dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                        @if($user->fotoUrl())
                            <img src="{{ $user->fotoUrl() }}" alt="{{ $user->name }}" class="avatar avatar-sm">
                        @else
                            <span class="avatar avatar-sm">{{ $user->inisial() }}</span>
                        @endif
                        <span class="ms-2 d-none d-md-inline">{{ $user->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content-wrapper">
            <div class="container-fluid py-4 px-4">
                @if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
                @if(session('error'))<div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-x-circle me-1"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
                @if($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                @yield('content')
            </div>
        </main>

        <footer class="text-center text-muted py-3"><small>&copy; {{ date('Y') }} TugasKu &middot; Kelola tugas kuliah dengan lebih tertata</small></footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            document.getElementById('sidebarToggle').addEventListener('click', function () {
                if (window.innerWidth >= 992) {
                    const hidden = sidebar.style.transform === 'translateX(-100%)';
                    sidebar.style.transform = hidden ? '' : 'translateX(-100%)';
                    document.querySelector('.main').style.marginLeft = hidden ? '' : '0';
                } else { sidebar.classList.toggle('show'); }
            });
            document.querySelector('.main').addEventListener('click', function () {
                if (window.innerWidth < 992) sidebar.classList.remove('show');
            });
            const ikon = document.querySelector('#temaToggle i');
            const pasang = t => { document.documentElement.setAttribute('data-bs-theme', t); localStorage.setItem('tema', t);
                                  ikon.className = 'bi ' + (t === 'dark' ? 'bi-sun' : 'bi-moon-stars'); };
            pasang(localStorage.getItem('tema') || 'light');
            document.getElementById('temaToggle').addEventListener('click', () =>
                pasang(document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark'));
        })();
    </script>
    @stack('scripts')
</body>
</html>
