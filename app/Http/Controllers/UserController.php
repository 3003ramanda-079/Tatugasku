<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $dasar = User::query();

        $statistik = [
            'total' => (clone $dasar)->count(),
            'admin' => (clone $dasar)->where('role', 'admin')->count(),
            'aktif' => (clone $dasar)->where('role', 'user')->where('is_active', true)->count(),
            'nonaktif' => (clone $dasar)->where('is_active', false)->count(),
        ];

        $query = User::withCount([
            'tasks',
            'tasks as tasks_selesai_count' => function ($q) {
                $q->where('status', 'selesai');
            },
        ]);

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%")
                    ->orWhere('no_wa', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        if ($request->filled('whatsapp')) {
            if ($request->whatsapp === 'aktif') {
                $query->where('wa_aktif', true)->whereNotNull('no_wa')->where('no_wa', '!=', '');
            } elseif ($request->whatsapp === 'nonaktif') {
                $query->where(function ($q) {
                    $q->where('wa_aktif', false)->orWhereNull('no_wa')->orWhere('no_wa', '');
                });
            }
        }

        $users = $query->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users', 'statistik'));
    }

    public function create()
    {
        $user = new User();
        return view('users.form', compact('user'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(array_merge($this->aturan(), [
            'password' => 'required|min:8|confirmed',
            'no_wa' => 'nullable|string|max:25',
        ]), $this->pesan());

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = $data['password'];
        $user->role = $data['role'];
        $user->is_active = $request->boolean('is_active');
        $user->no_wa = $data['no_wa'] ?? null;
        $user->wa_aktif = $request->boolean('wa_aktif');
        $user->save();

        return redirect()->route('users.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate(array_merge($this->aturan($user->id), [
            'password' => 'nullable|min:8|confirmed',
            'no_wa' => 'nullable|string|max:25',
        ]), $this->pesan());

        if ($user->id === auth()->id() &&
            ($data['role'] !== 'admin' || !$request->boolean('is_active'))) {
            return back()->with('error', 'Anda tidak dapat menurunkan role atau menonaktifkan akun sendiri.')->withInput();
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        $user->is_active = $request->boolean('is_active');
        $user->no_wa = $data['no_wa'] ?? null;
        $user->wa_aktif = $request->boolean('wa_aktif');

        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Akun berhasil dihapus.');
    }

    private function aturan(?int $ignoreId = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
            'role' => ['required', Rule::in(['admin', 'user'])],
        ];
    }

    private function pesan(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }
}