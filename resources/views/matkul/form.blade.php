@extends('layouts.tugasku')
@section('title', $matkul->exists ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0">{{ $matkul->exists ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' }}</h3>
    <a href="{{ route('matkul.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card"><div class="card-body">
    <form method="POST" action="{{ $matkul->exists ? route('matkul.update', $matkul) : route('matkul.store') }}" class="row g-3">
        @csrf
        @if($matkul->exists) @method('PUT') @endif

        <div class="col-md-3"><label class="form-label fw-semibold">Kode</label>
            <input type="text" name="kode" value="{{ old('kode', $matkul->kode) }}" class="form-control" placeholder="IF301"></div>
        <div class="col-md-9"><label class="form-label fw-semibold">Nama Mata Kuliah</label>
            <input type="text" name="nama" value="{{ old('nama', $matkul->nama) }}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label fw-semibold">Dosen</label>
            <input type="text" name="dosen" value="{{ old('dosen', $matkul->dosen) }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label fw-semibold">SKS</label>
            <input type="number" name="sks" min="1" max="6" value="{{ old('sks', $matkul->sks ?? 2) }}" class="form-control" required></div>
        <div class="col-md-3"><label class="form-label fw-semibold">Semester</label>
            <input type="number" name="semester" min="1" max="14" value="{{ old('semester', $matkul->semester) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label fw-semibold">Hari Kuliah</label>
            <select name="hari" class="form-select"><option value="">-</option>
                @foreach(\App\Models\MataKuliah::HARI as $h)<option @selected(old('hari', $matkul->hari) === $h)>{{ $h }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label fw-semibold">Jam</label>
            <input type="text" name="jam" value="{{ old('jam', $matkul->jam) }}" class="form-control" placeholder="08.00 - 10.30"></div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Warna Label</label>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                @foreach(\App\Models\MataKuliah::WARNA as $w)
                    <label class="m-0" style="cursor:pointer"><input type="radio" name="warna" value="{{ $w }}" class="d-none warna-opt" @checked(old('warna', $matkul->warna) === $w)>
                        <span class="dot" style="background: {{ $w }}; width: 26px; height: 26px; border: 3px solid transparent"></span></label>
                @endforeach
            </div>
        </div>
        <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
    </form>
</div></div>
@endsection

@push('styles')<style>.warna-opt:checked + .dot { border-color: var(--bs-body-color) !important; transform: scale(1.15); }</style>@endpush
