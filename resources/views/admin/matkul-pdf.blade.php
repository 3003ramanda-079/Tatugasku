<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
h2 { text-align: center; margin-bottom: 5px; }
p { text-align: center; color: #555; }
table { width: 100%; border-collapse: collapse; margin-top: 18px; }
th, td { border: 1px solid #aaa; padding: 7px; text-align: left; }
th { background: #dbeafe; }
.footer { margin-top: 20px; text-align: right; color: #666; }
</style>
</head>
<body>
<h2>LAPORAN SEMUA MATA KULIAH</h2>
<p>TUGASKU | Dicetak {{ $tanggal }} | Total: {{ $matkul->count() }} mata kuliah</p>
<table>
<thead>
<tr>
<th>No</th><th>Mata Kuliah</th><th>Kode</th><th>Dosen</th>
<th>SKS</th><th>Semester</th><th>Hari</th><th>Jam</th>
<th>Mahasiswa</th><th>Jumlah Tugas</th>
</tr>
</thead>
<tbody>
@forelse($matkul as $m)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $m->nama }}</td>
<td>{{ $m->kode ?: '-' }}</td>
<td>{{ $m->dosen ?: '-' }}</td>
<td>{{ $m->sks }}</td>
<td>{{ $m->semester ?: '-' }}</td>
<td>{{ $m->hari ?: '-' }}</td>
<td>{{ $m->jam ?: '-' }}</td>
<td>{{ $m->user->name ?? '-' }}</td>
<td>{{ $m->tasks_count }}</td>
</tr>
@empty
<tr><td colspan="10" style="text-align:center">Belum ada data mata kuliah.</td></tr>
@endforelse
</tbody>
</table>
<div class="footer">Sistem Informasi TUGASKU</div>
</body>
</html>