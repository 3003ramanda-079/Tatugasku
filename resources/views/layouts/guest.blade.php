<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
    <title>@yield('title') - TugasKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Source Sans 3', system-ui, sans-serif; min-height: 100vh; margin: 0;
               background: linear-gradient(135deg, #1e3a8a 0%, #6d28d9 55%, #db2777 100%); }
        .auth-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
        .auth-card { width: 100%; max-width: 900px; border: 0; border-radius: 18px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,.35); }
        .auth-side { background: linear-gradient(160deg, #0f172a, #312e81); color: #fff; padding: 2.5rem; position: relative; }
        .auth-side .big { font-size: 7rem; opacity: .12; position: absolute; right: -10px; bottom: -20px; }
        .auth-side li { margin-bottom: .6rem; }
        .logo { width: 46px; height: 46px; border-radius: 12px; display: grid; place-items: center; font-size: 1.4rem;
                background: linear-gradient(135deg, #3b82f6, #a855f7); }
        .btn-grad { background: linear-gradient(90deg, #2563eb, #7c3aed); border: 0; color: #fff; font-weight: 600; }
        .btn-grad:hover { color: #fff; filter: brightness(1.1); }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="card auth-card"><div class="row g-0">
        <div class="col-md-5 auth-side d-none d-md-block overflow-hidden">
            <div class="d-flex align-items-center gap-2 mb-4"><span class="logo"><i class="bi bi-journal-check"></i></span><span class="fs-3 fw-bold">TugasKu</span></div>
            <h4 class="mb-3">Atur tugas kuliah, tanpa ada yang terlewat.</h4>
            <ul class="list-unstyled opacity-75">
                <li><i class="bi bi-check2-circle me-2 text-info"></i>Daftar tugas dengan prioritas &amp; status</li>
                <li><i class="bi bi-check2-circle me-2 text-info"></i>Kalender deadline berwarna per mata kuliah</li>
                <li><i class="bi bi-check2-circle me-2 text-info"></i>Pengingat otomatis H-3, H-1, dan hari-H</li>
                <li><i class="bi bi-check2-circle me-2 text-info"></i>Grafik progres &amp; timer fokus</li>
            </ul>
            <img src="{{ asset('img/login-art.svg') }}" alt="" class="img-fluid mt-3 position-relative">
        </div>
        <div class="col-md-7 bg-white p-4 p-md-5">
            @yield('content')
        </div>
    </div></div>
</div>
</body>
</html>
