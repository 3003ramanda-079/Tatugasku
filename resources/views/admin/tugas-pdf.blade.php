<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Semua Tugas Mahasiswa</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h2 { text-align: center; margin-bottom: 5px; color: #183b70; }
        .info { text-align: center; margin-bottom: 18px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #dbeafe; color: #17365d; }
        th, td { border: 1px solid #999; padding: 7px 5px; text-align: left; }
        th { text-align: center; }
        .center { text-align: center; }
        .footer { margin-top: 15px; text-align: right; font-size: 9px; color: #666; }
    </style>
</head>
<body>
    <h2>LAPORAN SEMUA TUGAS MAHASISWA</h2>
    <div class="info">
        Tanggal cetak: {{ now()->format('d-m-Y H:i') }} |
        Jumlah tugas: {{ $tasks->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">Mahasiswa</th>
                <th width="22%">Judul Tugas</th>
                <th width="17%">Mata Kuliah</th>
                <th width="12%">Deadline</th>
                <th width="12%">Prioritas</th>
                <th width="17%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $i => $t)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $t->user->name ?? '-' }}</td>
                    <td>{{ $t->judul }}</td>
                    <td>{{ $t->mataKuliah->nama ?? '-' }}</td>
                    <td class="center">{{ $t->deadline ? $t->deadline->format('d-m-Y') : '-' }}</td>
                    <td>{{ ucfirst($t->prioritas) }}</td>
                    <td>{{ $t->statusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">Tidak ada data tugas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Dicetak dari aplikasi TugasKu</div>
</body>
</html>
