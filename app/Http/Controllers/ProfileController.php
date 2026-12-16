<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'ringkas' => [
                'tugas'   => Task::where('user_id', $user->id)->count(),
                'selesai' => Task::where('user_id', $user->id)->where('status', 'selesai')->count(),
                'matkul'  => $user->mataKuliah()->count(),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'no_wa' => 'nullable|string|max:20',
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.max'   => 'Ukuran foto maksimal 2 MB.',
        ]);

        $nomor = WhatsAppService::normalisasi($data['no_wa'] ?? null);

        if (filled($data['no_wa'] ?? null) && ! $nomor) {
            return back()
                ->withErrors(['no_wa' => 'Nomor WhatsApp tidak valid. Contoh: 08123456789'])
                ->withInput();
        }

        if ($request->boolean('wa_aktif') && ! $nomor) {
            return back()
                ->withErrors(['no_wa' => 'Isi nomor WhatsApp untuk mengaktifkan pengingat.'])
                ->withInput();
        }

        $fotoLama = $user->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $folder = public_path('uploads/foto-profil');

            if (! is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $file = $request->file('foto');
            $nama = 'user-' . $user->id . '-' . bin2hex(random_bytes(8)) . '.' . $file->extension();

            $file->move($folder, $nama);
            $fotoBaru = 'uploads/foto-profil/' . $nama;
        } elseif ($request->boolean('hapus_foto')) {
            $fotoBaru = null;
        } else {
            $fotoBaru = $fotoLama;
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->no_wa = $nomor;
        $user->wa_aktif = $nomor !== null && $request->boolean('wa_aktif');
        $user->foto = $fotoBaru;
        $user->save();

        if ($fotoLama !== $fotoBaru) {
            $this->hapusFoto($fotoLama);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function tesWa(Request $request, WhatsAppService $wa)
    {
        $user = $request->user();

        if (! $wa->aktif()) {
            return back()->with('error', 'FONNTE_TOKEN belum diisi di file .env.');
        }

        if (! $user->no_wa) {
            return back()->with('error', 'Simpan nomor WhatsApp terlebih dahulu.');
        }

        $berhasil = $wa->kirim(
            $user->no_wa,
            "Halo {$user->name}, pengingat WhatsApp TugasKu sudah terhubung."
        );

        return back()->with(
            $berhasil ? 'success' : 'error',
            $berhasil
                ? 'Pesan tes berhasil dikirim. Silakan cek WhatsApp kamu.'
                : 'Pesan gagal dikirim. Periksa token dan koneksi perangkat Fonnte.'
        );
    }

    public function password(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password'      => 'required|min:8|confirmed',
        ], [
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        if (! Hash::check($request->password_lama, $request->user()->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama salah.',
            ]);
        }

        $request->user()->update([
            'password' => $request->password,
        ]);

        return back()->with('success', 'Password berhasil diganti.');
    }

    private function hapusFoto(?string $path): void
    {
        if (
            $path &&
            str_starts_with($path, 'uploads/foto-profil/') &&
            is_file(public_path($path))
        ) {
            @unlink(public_path($path));
        }
    }
}