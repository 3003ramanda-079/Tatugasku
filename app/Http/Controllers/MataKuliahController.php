<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    public function index()
    {
        return view('matkul.index', [
            'daftar' => MataKuliah::milik(auth()->user())->with('user')
                ->withCount(['tasks', 'tasks as aktif_count' => fn ($q) => $q->aktif()])
                ->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('matkul.form', ['matkul' => new MataKuliah(['sks' => 2, 'warna' => MataKuliah::WARNA[array_rand(MataKuliah::WARNA)]])]);
    }

    public function store(Request $request)
    {
        MataKuliah::create($this->validasi($request, auth()->id()) + ['user_id' => auth()->id()]);

        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah)
    {
        $this->otorisasi($mataKuliah);

        return view('matkul.form', ['matkul' => $mataKuliah]);
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $this->otorisasi($mataKuliah);
        $mataKuliah->update($this->validasi($request, $mataKuliah->user_id, $mataKuliah->id));

        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $this->otorisasi($mataKuliah);

        // Mata kuliah yang masih punya tugas tidak boleh dihapus agar data tidak hilang tanpa sengaja.
        if ($mataKuliah->tasks()->exists()) {
            return back()->with('error', 'Mata kuliah masih memiliki tugas. Hapus atau pindahkan tugasnya terlebih dahulu.');
        }

        $mataKuliah->delete();

        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }

    private function validasi(Request $request, int $pemilikId, ?int $ignoreId = null): array
    {
        return $request->validate([
            'kode'     => 'nullable|string|max:20',
            'nama'     => ['required', 'string', 'max:255', Rule::unique('mata_kuliah', 'nama')->where('user_id', $pemilikId)->ignore($ignoreId)],
            'dosen'    => 'nullable|string|max:255',
            'sks'      => 'required|integer|min:1|max:6',
            'semester' => 'nullable|integer|min:1|max:14',
            'hari'     => ['nullable', Rule::in(MataKuliah::HARI)],
            'jam'      => 'nullable|string|max:20',
            'warna'    => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], [
            'nama.required' => 'Nama mata kuliah wajib diisi.',
            'nama.unique'   => 'Mata kuliah ini sudah ada.',
            'sks.required'  => 'SKS wajib diisi.',
            'warna.regex'   => 'Format warna tidak valid.',
        ]);
    }
}
