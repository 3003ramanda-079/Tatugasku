<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminWhatsAppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataContohController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\PengingatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
| Hak akses
| admin : seluruh data dan manajemen akun
| user  : hanya tugas, mata kuliah, dan pengingat miliknya sendiri
*/

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/data-contoh', [DataContohController::class, 'store'])->name('data.contoh');

    // Tugas (rute statis didaftarkan sebelum {task})
    Route::get('/tugas/export', [TaskController::class, 'export'])->name('tugas.export');
    Route::get('/kalender', [TaskController::class, 'kalender'])->name('kalender');
    Route::get('/kalender/events', [TaskController::class, 'events'])->name('kalender.events');
    Route::patch('/tugas/{task}/status', [TaskController::class, 'status'])->name('tugas.status');
    Route::resource('tugas', TaskController::class)->parameters(['tugas' => 'task']);

    // Mata kuliah
    Route::resource('mata-kuliah', MataKuliahController::class)->except('show')
        ->names('matkul')->parameters(['mata-kuliah' => 'mataKuliah']);

    // Pengingat
    Route::get('/pengingat', [PengingatController::class, 'index'])->name('pengingat.index');
    Route::patch('/pengingat/semua', [PengingatController::class, 'tandaiSemua'])->name('pengingat.semua');
    Route::patch('/pengingat/{reminder}', [PengingatController::class, 'tandai'])->name('pengingat.tandai');

    // Profil
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/wa-tes', [ProfileController::class, 'tesWa'])->name('profile.wa.tes');
    Route::patch('/profil/password', [ProfileController::class, 'password'])->name('profile.password');
});

// Admin: panel khusus administrator
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/tugas', [AdminController::class, 'tugas'])->name('tugas');
        Route::get('/tugas/export', [AdminController::class, 'exportTugas'])->name('tugas.export');
        Route::get('/tugas/pdf', [AdminController::class, 'exportTugasPdf'])->name('tugas.pdf');
        Route::delete('/tugas/{task}', [AdminController::class, 'hapusTugas'])->name('tugas.destroy');
        Route::get('/mata-kuliah', [AdminController::class, 'matkul'])->name('matkul');
        Route::get('/mata-kuliah/export', [AdminController::class, 'exportMatkulCsv'])->name('matkul.export');
        Route::get('/mata-kuliah/pdf', [AdminController::class, 'exportMatkulPdf'])->name('matkul.pdf');
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
        Route::get('/laporan/export', [AdminController::class, 'exportLaporan'])->name('laporan.export');
        Route::get('/laporan/pdf', [AdminController::class, 'exportLaporanPdf'])->name('laporan.pdf');
        Route::get('/mahasiswa/{user}', [AdminController::class, 'mahasiswa'])->name('mahasiswa');

        // Monitoring WhatsApp
        Route::get('/whatsapp/pdf', [AdminWhatsAppController::class, 'exportPdf'])->name('whatsapp.pdf');
        Route::get('/whatsapp', [AdminWhatsAppController::class, 'index'])->name('whatsapp.index');
        Route::post('/whatsapp/{reminder}/kirim-ulang', [AdminWhatsAppController::class, 'kirimUlang'])->name('whatsapp.kirim-ulang');
    });

    // Manajemen akun
    Route::resource('users', UserController::class)->except('show');
});

