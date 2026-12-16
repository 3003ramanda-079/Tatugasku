# TugasKu

Aplikasi manajemen tugas kuliah berbasis **Laravel 12** dengan tampilan yang sama dengan proyek KoperasiKu
(Bootstrap 5, sidebar gelap, kartu statistik berwarna, sistem role admin / user).

## Fitur
- Login, registrasi, dan role **admin** / **user** (user hanya melihat data miliknya, admin melihat semuanya)
- **Dashboard**: banner sambutan, 4 kartu statistik, progres penyelesaian, grafik tugas per mata kuliah & tugas selesai per minggu, daftar deadline terdekat, **timer fokus Pomodoro**
- **Tugas**: tambah / edit / hapus, prioritas (rendah-sedang-tinggi), status (belum-proses-selesai), link referensi, pencarian, filter, pagination, halaman detail, **ekspor CSV**
- **Kalender deadline** (FullCalendar) dengan warna per mata kuliah
- **Mata kuliah**: kode, dosen, SKS, semester, jadwal, dan warna label
- **Pengingat otomatis** H-3, H-1, dan hari-H + lonceng notifikasi di topbar
- **Profil**: foto, ubah data, ganti password
- **Panel Admin** (`/admin`, khusus role admin):
  - Dashboard admin: statistik seluruh sistem, grafik status & penyelesaian mingguan, peringkat mahasiswa, mahasiswa yang perlu perhatian, aktivitas terbaru
  - Semua Tugas: pantau tugas semua mahasiswa dengan filter mahasiswa / status / prioritas, hapus, ekspor CSV
  - Semua Mata Kuliah: daftar mata kuliah seluruh mahasiswa
  - Laporan Mahasiswa: rekap penyelesaian per mahasiswa, halaman detail, ekspor CSV
  - Manajemen User: tambah, edit, aktif/nonaktif, hapus akun
- **Pengingat WhatsApp**: user mengisi nomor WA di Profil, lalu H-3, H-1, dan hari-H deadline dikirim otomatis lewat Fonnte
- **Mode gelap / terang**

## Perubahan dari versi lama
- Tabel `pengguna` yang terpisah dihapus; tugas kini terhubung ke akun login (`users`), sehingga data tiap mahasiswa terpisah.
- File PHP native lama (`index.php`, `tambah.php`, `includes/`, `assets/`, `data/`) dan `public/css` dibuang karena tidak dipakai Laravel.
- Tampilan dipindah dari AdminLTE 3 ke template KoperasiKu (Bootstrap 5).

## Menjalankan
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```
Akun demo (password `password123`): `admin@tugasku.test` (admin) dan `mahasiswa@tugasku.test` (user).

Tes: `php artisan test`

## Pengingat WhatsApp (Fonnte)
1. Daftar di fonnte.com, tambahkan device, lalu scan QR dengan WhatsApp pengirim.
2. Salin token device ke `.env`: `FONNTE_TOKEN=xxxxxxxx`, lalu `php artisan config:clear`.
3. Jalankan `php artisan migrate` (menambah kolom `no_wa`, `wa_aktif`, `wa_terkirim_pada`).
4. Tiap user mengisi nomor WA dan mengaktifkan pengingat di menu **Profil**, lalu klik **Kirim Pesan Tes**.
5. Pengiriman otomatis berjalan setiap pukul 07:00 lewat scheduler:
   - Saat pengembangan: `php artisan schedule:work` (biarkan terminal terbuka)
   - Di Windows/Laragon: buat tugas di Task Scheduler yang menjalankan `php artisan schedule:run` setiap menit, folder awal = folder proyek
   - Uji manual: `php artisan tugasku:kirim-wa --dry-run` (lihat daftar) atau tanpa `--dry-run` (kirim sungguhan)
