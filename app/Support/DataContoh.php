<?php

namespace App\Support;

use App\Models\MataKuliah;
use App\Models\Task;
use App\Models\User;

class DataContoh
{
    /** Isi akun dengan mata kuliah dan tugas contoh. Mengembalikan false bila akun sudah punya mata kuliah. */
    public static function isi(User $user): bool
    {
        if ($user->mataKuliah()->exists()) {
            return false;
        }

        $matkul = [];
        foreach ([
            ['IF301', 'Pemrograman Web',               'Bu Sari',   3, 5, 'Senin',  '08.00 - 10.30', '#2563eb'],
            ['IF302', 'Basis Data',                    'Pak Budi',  3, 5, 'Selasa', '10.30 - 13.00', '#7c3aed'],
            ['IF303', 'Pengembangan Start-Up Digital', 'Bu Rina',   2, 5, 'Rabu',   '13.00 - 14.40', '#ea580c'],
            ['IF304', 'Jaringan Komputer',             'Pak Andi',  3, 5, 'Kamis',  '08.00 - 10.30', '#0d9488'],
            ['UM101', 'Bahasa Inggris',                'Ms. Laura', 2, 5, 'Jumat',  '09.00 - 10.40', '#db2777'],
            ['IF305', 'Kecerdasan Buatan',             'Pak Dimas', 3, 5, 'Sabtu',  '08.00 - 10.30', '#ca8a04'],
        ] as [$kode, $nama, $dosen, $sks, $smt, $hari, $jam, $warna]) {
            $matkul[$kode] = MataKuliah::create([
                'user_id' => $user->id, 'kode' => $kode, 'nama' => $nama, 'dosen' => $dosen,
                'sks' => $sks, 'semester' => $smt, 'hari' => $hari, 'jam' => $jam, 'warna' => $warna,
            ]);
        }

        foreach ([
            ['IF301', 'Proyek akhir aplikasi Laravel',   'Bangun aplikasi manajemen tugas lengkap dengan login dan laporan.', 6,  'tinggi', 'proses'],
            ['IF301', 'Quiz HTML & CSS',                  null,                                                              -2, 'rendah', 'selesai'],
            ['IF301', 'Slide presentasi MVC',             'Jelaskan alur Model, View, Controller.',                           12, 'rendah', 'belum'],
            ['IF302', 'ERD dan normalisasi studi kasus',  'Kumpulkan dalam bentuk PDF.',                                      2,  'tinggi', 'belum'],
            ['IF302', 'Latihan query JOIN',               null,                                                              0,  'sedang', 'proses'],
            ['IF302', 'Tugas stored procedure',           null,                                                              -9, 'sedang', 'selesai'],
            ['IF303', 'Pitch deck ide start-up',          'Maksimal 10 slide.',                                               9,  'sedang', 'belum'],
            ['IF303', 'Analisis pasar kompetitor',        'Minimal 3 kompetitor.',                                            5,  'tinggi', 'belum'],
            ['IF304', 'Laporan praktikum subnetting',     null,                                                              -1, 'sedang', 'belum'],
            ['IF304', 'Rangkuman model OSI',              null,                                                              4,  'rendah', 'belum'],
            ['UM101', 'Essay: My Future Career',          '500 kata.',                                                        1,  'sedang', 'proses'],
            ['UM101', 'Presentasi kelompok',              null,                                                              -5, 'rendah', 'selesai'],
            ['IF305', 'Implementasi algoritma A*',        'Gunakan Python.',                                                  7,  'tinggi', 'belum'],
            ['IF305', 'Review jurnal machine learning',   null,                                                              -3, 'sedang', 'selesai'],
        ] as [$kode, $judul, $desk, $hari, $prio, $status]) {
            $task = Task::create([
                'user_id' => $user->id, 'matkul_id' => $matkul[$kode]->id, 'judul' => $judul, 'deskripsi' => $desk,
                'deadline' => now()->addDays($hari)->toDateString(), 'prioritas' => $prio, 'status' => $status,
                'selesai_pada' => $status === 'selesai' ? now()->subDays(abs($hari)) : null,
            ]);
            $task->buatPengingat();
        }

        return true;
    }
}
