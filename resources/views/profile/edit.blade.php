
@extends('layouts.tugasku')

@section('title', 'Profil Saya')

@section('content')
<h3 class="page-title mb-3">Profil Saya</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data berikut:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                @if($user->fotoUrl())
                    <img src="{{ $user->fotoUrl() }}"
                         class="avatar mb-3"
                         style="width:110px;height:110px"
                         alt="Foto profil">
                @else
                    <div class="avatar mx-auto mb-3"
                         style="width:110px;height:110px;font-size:2.5rem">
                        {{ $user->inisial() }}
                    </div>
                @endif

                <h5 class="mb-0">{{ $user->name }}</h5>
                <div class="text-muted">{{ $user->email }}</div>

                <span class="badge {{ $user->isAdmin() ? 'text-bg-danger' : 'text-bg-info' }} mt-2">
                    {{ ucfirst($user->role) }}
                </span>

                <div class="row mt-4 g-2">
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-primary">{{ $ringkas['tugas'] }}</div>
                        <div class="small text-muted">Tugas</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-success">{{ $ringkas['selesai'] }}</div>
                        <div class="small text-muted">Selesai</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-4 fw-bold text-warning">{{ $ringkas['matkul'] }}</div>
                        <div class="small text-muted">Matkul</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="mb-3">Informasi Akun</h5>

                <form method="POST"
                      action="{{ route('profile.update') }}"
                      enctype="multipart/form-data"
                      class="row g-3">
                    @csrf
                    @method('PATCH')

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" name="name"
                               value="{{ old('name', $user->name) }}"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $user->email) }}"
                               class="form-control" required>
                    </div>

                    @unless($user->isAdmin())
                        <div class="col-12">
                            <hr>
                            <h5 class="text-success">
                                <i class="bi bi-whatsapp"></i>
                                Pengaturan WhatsApp
                            </h5>
                            <p class="text-muted small">
                                Aktifkan fitur ini agar pengingat deadline tugas
                                dapat dikirim ke WhatsApp kamu.
                            </p>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Nomor WhatsApp</label>
                            <input type="text"
                                   name="no_wa"
                                   value="{{ old('no_wa', $user->no_wa) }}"
                                   class="form-control"
                                   placeholder="Contoh: 081234567890">
                            <div class="form-text">
                                Gunakan nomor WhatsApp aktif. Nomor 08 akan
                                dinormalisasi menjadi format 62.
                            </div>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold d-block">Status Pengingat</label>

                            <input type="hidden" name="wa_aktif" value="0">

                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       name="wa_aktif"
                                       value="1"
                                       id="wa"
                                       @checked((bool) old('wa_aktif', $user->wa_aktif))>

                                <label class="form-check-label fw-semibold" for="wa">
                                    Aktifkan WhatsApp
                                </label>
                            </div>

                            <div class="form-text">
                                Jika aktif, sistem dapat mengirim pengingat H-3,
                                H-1, dan Hari-H.
                            </div>
                        </div>
                    @endunless

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Foto Profil
                            <span class="text-muted fw-normal">(JPG/PNG/WEBP, maks 2 MB)</span>
                        </label>

                        <input type="file" name="foto"
                               accept="image/jpeg,image/png,image/webp"
                               class="form-control">

                        @if($user->foto)
                            <div class="form-check mt-2">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="hapus_foto"
                                       value="1"
                                       id="hf">
                                <label class="form-check-label" for="hf">
                                    Hapus foto saat ini
                                </label>
                            </div>
                        @endif
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @unless($user->isAdmin())
            <div class="card mb-3">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="mb-1">
                            <i class="bi bi-whatsapp text-success"></i>
                            Tes Pengingat WhatsApp
                        </h5>
                        <div class="small text-muted">
                            Simpan nomor WhatsApp terlebih dahulu, lalu lakukan tes.
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.wa.tes') }}">
                        @csrf
                        <button type="submit"
                                class="btn btn-success"
                                @disabled(! $user->no_wa)>
                            <i class="bi bi-send"></i> Kirim Pesan Tes
                        </button>
                    </form>
                </div>
            </div>
        @endunless

        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Ganti Password</h5>

                <form method="POST"
                      action="{{ route('profile.password') }}"
                      class="row g-3">
                    @csrf
                    @method('PATCH')

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Password Lama</label>
                        <input type="password" name="password_lama"
                               class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="password"
                               class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Ulangi Password Baru</label>
                        <input type="password" name="password_confirmation"
                               class="form-control" required>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-key"></i> Ganti Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
