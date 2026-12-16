<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Mahasiswa - TugasKu</title>
<style>
@page { margin: 30px 25px 45px; }
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 10px;
    color: #243247;
}
.header {
    text-align: center;
    border-bottom: 3px solid #2563eb;
    padding-bottom: 12px;
    margin-bottom: 20px;
}
.header h1 { margin: 0; color: #1e3a8a; font-size: 23px; }
.header p { margin: 5px 0; color: #64748b; }
.info { margin-bottom: 14px; }
table { width: 100%; border-collapse: collapse; }
th {
    background: #dbeafe;
    color: #1e3a8a;
    padding: 9px 5px;
    border: 1px solid #bfdbfe;
}
td {
    padding: 8px 5px;
    border: 1px solid #dbe2ea;
}
tr:nth-child(even) { background: #f8fafc; }
.center { text-align: center; }
.footer {
    position: fixed;
    bottom: -25px;
    left: 0;
    right: 0;
    text-align: center;
    color: #64748b;
    font-size: 9px;
    border-top: 1px solid #cbd5e1;
    padding-top: 7px;
}
.total {
    margin-top: 15px;
    padding: 10px;
    background: #eff6ff;
}
</style>
</head>
<body>
<div class="header">
    <h1>TUGASKU</h1>
    <p>LAPORAN PENYELESAIAN TUGAS MAHASISWA</p>
    <p>Sistem Informasi Manajemen Tugas Kuliah</p>
</div>

<div class="info">
    <strong>Tanggal Cetak:</strong> {{ $tanggal }}<br>
    <strong>Jumlah Mahasiswa:</strong> {{ $ringkasan->count() }} orang
</div>

<table>
<thead>
<tr>
    <th>No.</th>
    <th>Nama Mahasiswa</th>
    <th>Email</th>
    <th>Status Akun</th>
    <th>Total</th>
    <th>Belum</th>
    <th>Proses</th>
    <th>Selesai</th>
    <th>Terlambat</th>
    <th>Penyelesaian</th>
</tr>
</thead>
<tbody>
@forelse($ringkasan as $i => $u)
<tr>
    <td class="center">{{ $i + 1 }}</td>
    <td>{{ $u->name }}</td>
    <td>{{ $u->email }}</td>
    <td class="center">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
    <td class="center">{{ $u->tugas_total }}</td>
    <td class="center">{{ $u->tugas_belum }}</td>
    <td class="center">{{ $u->tugas_proses }}</td>
    <td class="center">{{ $u->tugas_selesai }}</td>
    <td class="center">{{ $u->tugas_terlambat }}</td>
    <td class="center">{{ $u->persen }}%</td>
</tr>
@empty
<tr><td colspan="10" class="center">Belum ada data mahasiswa.</td></tr>
@endforelse
</tbody>
</table>

<div class="total">
    <strong>Jumlah seluruh mahasiswa:</strong>
    {{ $ringkasan->count() }} orang
</div>

<div class="footer">
    TugasKu - Laporan dibuat otomatis pada {{ $tanggal }}
</div>
</body>
</html>
