<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Monitoring WhatsApp TugasKu</title>
    <style>
        @page { margin: 25px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #263238;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #198754;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        h2 { margin: 0 0 5px; color: #176b45; }
        p { margin: 3px 0; }
        .info { margin-bottom: 15px; }
        .stats {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
        }
        .stats td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .stats strong { font-size: 16px; }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        .data th {
            background: #176b45;
            color: white;
            padding: 8px 5px;
            border: 1px solid #176b45;
        }
        .data td {
            border: 1px solid #ddd;
            padding: 7px 5px;
        }
        .data tr:nth-child(even) { background: #f3f7f5; }
        .center { text-align: center; }
        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 8px;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN MONITORING WHATSAPP</h2>
        <p>Sistem Informasi TugasKu</p>
        <p>Riwayat Pengiriman Pengingat Tugas Mahasiswa</p>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB<br>
        <strong>Jumlah Data:</strong> {{ $statistik['total'] }} pengingat
    </div>

    <table class="stats">
        <tr>
            <td>MENUNGGU<br><strong>{{ $statistik['menunggu'] }}</strong></td>
            <td>TERKIRIM<br><strong>{{ $statistik['terkirim'] }}</strong></td>
            <td>GAGAL<br><strong>{{ $statistik['gagal'] }}</strong></td>
            <td>TOTAL<br><strong>{{ $statistik['total'] }}</strong></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="16%">Mahasiswa</th>
                <th width="12%">Nomor WhatsApp</th>
                <th width="21%">Judul Tugas</th>
                <th width="8%">Jenis</th>
                <th width="9%">Tanggal Pengingat</th>
                <th width="9%">Status</th>
                <th width="11%">Waktu Terkirim</th>
                <th width="11%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reminders as $index => $reminder)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $reminder->task?->user?->name ?? 'Tidak ditemukan' }}</td>
                    <td>{{ $reminder->task?->user?->no_wa ?? '-' }}</td>
                    <td>{{ $reminder->task?->judul ?? '-' }}</td>
                    <td class="center">{{ $reminder->jenis }}</td>
                    <td class="center">
                        {{ $reminder->tanggal_kirim?->format('d/m/Y') ?? '-' }}
                    </td>
                    <td class="center">{{ ucfirst($reminder->wa_status ?? 'menunggu') }}</td>
                    <td class="center">
                        {{ $reminder->wa_terkirim_pada?->format('d/m/Y H:i') ?? '-' }}
                    </td>
                    <td>{{ $reminder->wa_pesan_error ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Tidak ada data pengingat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem TugasKu.
    </div>

</body>
</html>