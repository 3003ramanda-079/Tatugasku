<?php

namespace App\Http\Controllers;

use App\Support\DataContoh;

class DataContohController extends Controller
{
    public function store()
    {
        $berhasil = DataContoh::isi(auth()->user());

        return redirect()->route('dashboard')->with(
            $berhasil ? 'success' : 'error',
            $berhasil ? 'Data contoh berhasil ditambahkan: 6 mata kuliah dan 14 tugas.' : 'Data contoh hanya bisa ditambahkan pada akun yang belum punya mata kuliah.'
        );
    }
}
