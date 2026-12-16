<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $dasar = fn () => Task::milik($user);

        $total   = $dasar()->count();
        $selesai = $dasar()->where('status', 'selesai')->count();

        $stat = [
            'total'    => $total,
            'selesai'  => $selesai,
            'proses'   => $dasar()->where('status', 'proses')->count(),
            'belum'    => $dasar()->where('status', 'belum')->count(),
            'terlambat' => $dasar()->terlambat()->count(),
            'hari_ini' => $dasar()->aktif()->whereDate('deadline', now()->toDateString())->count(),
            'minggu_ini' => $dasar()->aktif()->whereBetween('deadline', [now()->toDateString(), now()->addDays(7)->toDateString()])->count(),
            'matkul'   => MataKuliah::milik($user)->count(),
            'persen'   => $total > 0 ? (int) round($selesai / $total * 100) : 0,
        ];

        $terdekat = $dasar()->aktif()->with('mataKuliah')->orderBy('deadline')
            ->orderByRaw("case prioritas when 'tinggi' then 0 when 'sedang' then 1 else 2 end")->limit(6)->get();

        // Data grafik: tugas aktif per mata kuliah.
        $perMatkul = MataKuliah::milik($user)->withCount(['tasks' => fn ($q) => $q->aktif()])
            ->get()->where('tasks_count', '>', 0)->sortByDesc('tasks_count')->take(8)->values();

        // Tugas selesai 6 minggu terakhir.
        $mingguan = [];
        for ($i = 5; $i >= 0; $i--) {
            $awal  = now()->startOfWeek()->subWeeks($i);
            $akhir = $awal->copy()->endOfWeek();
            $mingguan[] = [
                'label' => $awal->format('d/m'),
                'nilai' => $dasar()->where('status', 'selesai')->whereBetween('selesai_pada', [$awal, $akhir])->count(),
            ];
        }


        return view('dashboard', [
            'stat'      => $stat,
            'terdekat'  => $terdekat,
            'perMatkul' => $perMatkul,
            'mingguan'  => $mingguan,
        ]);
    }
}
