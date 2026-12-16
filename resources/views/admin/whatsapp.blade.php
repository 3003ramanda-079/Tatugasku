@extends('layouts.tugasku')

@section('title', 'Monitoring WhatsApp')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-whatsapp text-success"></i> Monitoring WhatsApp</h3>
            <p class="text-muted mb-0">Pantau pengiriman pengingat tugas mahasiswa.</p>
        </div>
        <div>
            <a href="{{ route('admin.whatsapp.pdf', request()->only('q', 'status')) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Menunggu</div>
                        <h3 class="fw-bold mb-0">{{ $statistik['menunggu'] }}</h3>
                    </div>
                    <i class="bi bi-clock-history fs-1 text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Terkirim</div>
                        <h3 class="fw-bold mb-0">{{ $statistik['terkirim'] }}</h3>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Gagal</div>
                        <h3 class="fw-bold mb-0">{{ $statistik['gagal'] }}</h3>
                    </div>
                    <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Mahasiswa Aktif</div>
                    <h4 class="fw-bold mb-0">{{ $statistik['mahasiswa'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Memiliki Nomor WhatsApp</div>
                    <h4 class="fw-bold mb-0">{{ $statistik['nomor_wa'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.whatsapp.index') }}" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Cari Mahasiswa</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama atau nomor WhatsApp...">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status Pengiriman</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                        <option value="terkirim" @selected(request('status') === 'terkirim')>Terkirim</option>
                        <option value="gagal" @selected(request('status') === 'gagal')>Gagal</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
                    <a href="{{ route('admin.whatsapp.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Riwayat Pengiriman Pengingat</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Nomor WhatsApp</th>
                        <th>Tugas</th>
                        <th>Jenis</th>
                        <th>Tanggal Pengingat</th>
                        <th>Status</th>
                        <th>Waktu Terkirim</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reminders as $reminder)
                        @php
                            $mahasiswa = $reminder->task?->user;
                            $status = $reminder->wa_status ?? 'menunggu';
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $mahasiswa?->name ?? 'Mahasiswa tidak ditemukan' }}</div>
                                <small class="text-muted">{{ $mahasiswa?->email ?? '-' }}</small>
                            </td>
                            <td>{{ $mahasiswa?->no_wa ?: '-' }}</td>
                            <td>{{ $reminder->task?->judul ?? '-' }}</td>
                            <td>{{ $reminder->jenis }}</td>
                            <td>{{ $reminder->tanggal_kirim?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                @if($status === 'terkirim')
                                    <span class="badge text-bg-success">Terkirim</span>
                                @elseif($status === 'gagal')
                                    <span class="badge text-bg-danger">Gagal</span>
                                @else
                                    <span class="badge text-bg-warning">Menunggu</span>
                                @endif
                            </td>
                            <td>{{ $reminder->wa_terkirim_pada?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>
                                @if($reminder->wa_pesan_error)
                                    <small class="text-danger">{{ $reminder->wa_pesan_error }}</small>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                            <td>
                                @if($status === 'gagal' && ! $reminder->wa_terkirim_pada)
                                    <form method="POST" action="{{ route('admin.whatsapp.kirim-ulang', $reminder) }}" onsubmit="return confirm('Kirim ulang pengingat WhatsApp ini?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-arrow-repeat"></i> Kirim Ulang
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-chat-dots fs-1"></i>
                                <div>Belum ada riwayat pengingat.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $reminders->links() }}
        </div>
    </div>
</div>
@endsection