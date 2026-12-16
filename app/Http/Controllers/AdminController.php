<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    /** Dashboard khusus admin: ringkasan seluruh sistem. */
    public function dashboard()
    {
        $total   = Task::count();
        $selesai = Task::where('status', 'selesai')->count();

        $stat = [
            'mahasiswa' => User::where('role', 'user')->count(),
            'aktif'     => User::where('role', 'user')->where('is_active', true)->count(),
            'nonaktif'  => User::where('role', 'user')->where('is_active', false)->count(),
            'tugas'     => $total,
            'selesai'   => $selesai,
            'proses'    => Task::where('status', 'proses')->count(),
            'belum'     => Task::where('status', 'belum')->count(),
            'terlambat' => Task::terlambat()->count(),
            'matkul'    => MataKuliah::count(),
            'baru'      => Task::where('created_at', '>=', now()->subDays(7))->count(),
            'persen'    => $total > 0 ? (int) round($selesai / $total * 100) : 0,
        ];

        // Tugas selesai (semua mahasiswa) 6 minggu terakhir.
        $mingguan = [];
        for ($i = 5; $i >= 0; $i--) {
            $awal  = now()->startOfWeek()->subWeeks($i);
            $akhir = $awal->copy()->endOfWeek();
            $mingguan[] = [
                'label' => $awal->format('d/m'),
                'nilai' => Task::where('status', 'selesai')->whereBetween('selesai_pada', [$awal, $akhir])->count(),
            ];
        }

        $ringkasan = $this->ringkasanMahasiswa();

        return view('admin.dashboard', [
            'stat'      => $stat,
            'mingguan'  => $mingguan,
            'peringkat' => $ringkasan->where('tugas_total', '>', 0)->sortByDesc('persen')->take(5)->values(),
            'perhatian' => $ringkasan->where('tugas_terlambat', '>', 0)->sortByDesc('tugas_terlambat')->take(5)->values(),
            'terbaru'   => User::where('role', 'user')->latest()->limit(5)->get(),
            'aktivitas' => Task::with(['user', 'mataKuliah'])->latest('updated_at')->limit(8)->get(),
        ]);
    }

    /** Pemantauan seluruh tugas dari semua mahasiswa. */
    public function tugas(Request $request)
    {
        return view('admin.tugas', [
            'tasks'     => $this->queryTugas($request)->paginate(12)->withQueryString(),
            'mahasiswa' => User::where('role', 'user')->orderBy('name')->get(['id', 'name']),
            'stat'      => [
                'total'     => Task::count(),
                'belum'     => Task::where('status', 'belum')->count(),
                'proses'    => Task::where('status', 'proses')->count(),
                'selesai'   => Task::where('status', 'selesai')->count(),
                'terlambat' => Task::terlambat()->count(),
            ],
        ]);
    }

    public function hapusTugas(Task $task)
    {
        $task->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    public function exportTugas(Request $request)
    {
        $tasks = $this->queryTugas($request)->get();

        return $this->unduhCsv('tugas-semua-'.now()->format('Ymd').'.csv',
            ['Mahasiswa', 'Email', 'Judul', 'Mata Kuliah', 'Deadline', 'Prioritas', 'Status'],
            $tasks->map(fn (Task $t) => [
                $t->user->name, $t->user->email, $t->judul, $t->mataKuliah->nama,
                $t->deadline->format('d/m/Y'), ucfirst($t->prioritas), $t->statusLabel(),
            ])->all());
    }

    /** Export seluruh tugas mahasiswa ke PDF dengan filter aktif. */
    public function exportTugasPdf(Request $request)
    {
        $tasks = $this->queryTugas($request)->get();

        $pdf = Pdf::loadView('admin.tugas-pdf', [
            'tasks' => $tasks,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-tugas-'.now()->format('Ymd').'.pdf');
    }
    /** Semua mata kuliah dari semua mahasiswa. */
    public function matkul(Request $request)
    {
        $matkul = MataKuliah::with('user')->withCount('tasks')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('nama', 'like', '%'.$request->q.'%')->orWhere('dosen', 'like', '%'.$request->q.'%')->orWhere('kode', 'like', '%'.$request->q.'%')))
            ->when($request->filled('user'), fn ($q) => $q->where('user_id', (int) $request->user))
            ->orderBy('nama')->paginate(12)->withQueryString();

        return view('admin.matkul', [
            'matkul'    => $matkul,
            'mahasiswa' => User::where('role', 'user')->orderBy('name')->get(['id', 'name']),
        ]);
    }


    /** Export seluruh mata kuliah ke CSV. */
    public function exportMatkulCsv(Request $request)
    {
        $data = MataKuliah::with('user')->withCount('tasks')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) =>
                $w->where('nama', 'like', '%'.$request->q.'%')
                  ->orWhere('dosen', 'like', '%'.$request->q.'%')
                  ->orWhere('kode', 'like', '%'.$request->q.'%')))
            ->when($request->filled('user'), fn ($q) => $q->where('user_id', (int) $request->user))
            ->orderBy('nama')->get();

        return $this->unduhCsv('mata-kuliah-'.now()->format('Ymd').'.csv',
            ['Mata Kuliah', 'Kode', 'Dosen', 'SKS', 'Semester', 'Hari', 'Jam', 'Mahasiswa', 'Email', 'Jumlah Tugas'],
            $data->map(fn ($m) => [
                $m->nama, $m->kode, $m->dosen, $m->sks, $m->semester,
                $m->hari, $m->jam, $m->user->name ?? '-', $m->user->email ?? '-',
                $m->tasks_count,
            ])->all());
    }

    /** Export seluruh mata kuliah ke PDF. */
    public function exportMatkulPdf(Request $request)
    {
        $matkul = MataKuliah::with('user')->withCount('tasks')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) =>
                $w->where('nama', 'like', '%'.$request->q.'%')
                  ->orWhere('dosen', 'like', '%'.$request->q.'%')
                  ->orWhere('kode', 'like', '%'.$request->q.'%')))
            ->when($request->filled('user'), fn ($q) => $q->where('user_id', (int) $request->user))
            ->orderBy('nama')->get();

        $pdf = Pdf::loadView('admin.matkul-pdf', [
            'matkul' => $matkul,
            'tanggal' => now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('mata-kuliah-'.now()->format('Ymd').'.pdf');
    }
    /** Laporan penyelesaian tugas per mahasiswa. */
    public function laporan(Request $request)
    {
        $ringkasan = $this->ringkasanMahasiswa($request->q);

        return view('admin.laporan', ['ringkasan' => $ringkasan->sortBy('name')->values()]);
    }

    public function exportLaporan()
    {
        return $this->unduhCsv('laporan-mahasiswa-'.now()->format('Ymd').'.csv',
            ['Nama', 'Email', 'Status Akun', 'Total Tugas', 'Belum', 'Proses', 'Selesai', 'Terlambat', 'Penyelesaian (%)'],
            $this->ringkasanMahasiswa()->sortBy('name')->map(fn ($u) => [
                $u->name, $u->email, $u->is_active ? 'Aktif' : 'Nonaktif', $u->tugas_total,
                $u->tugas_belum, $u->tugas_proses, $u->tugas_selesai, $u->tugas_terlambat, $u->persen,
            ])->all());
    }

    /** Export laporan mahasiswa ke PDF. */
    public function exportLaporanPdf(Request $request)
    {
        $ringkasan = $this->ringkasanMahasiswa($request->q)
            ->sortBy('name')
            ->values();

        $pdf = Pdf::loadView('admin.laporan-pdf', [
            'ringkasan' => $ringkasan,
            'tanggal' => now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-mahasiswa-'.now()->format('Ymd').'.pdf');
    }
    /** Detail satu mahasiswa. */
    public function mahasiswa(User $user)
    {
        $user = $this->ringkasanMahasiswa()->firstWhere('id', $user->id) ?? abort(404);

        return view('admin.mahasiswa', [
            'mhs'    => $user,
            'tugas'  => Task::with('mataKuliah')->where('user_id', $user->id)
                ->orderByRaw("case status when 'selesai' then 1 else 0 end")->orderBy('deadline')->limit(15)->get(),
            'matkul' => MataKuliah::where('user_id', $user->id)->withCount('tasks')->orderBy('nama')->get(),
        ]);
    }

    /** Mahasiswa (role user) beserta hitungan tugasnya. */
    private function ringkasanMahasiswa(?string $cari = null)
    {
        return User::where('role', 'user')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")))
            ->withCount([
                'tasks as tugas_total',
                'tasks as tugas_selesai'   => fn ($q) => $q->where('status', 'selesai'),
                'tasks as tugas_proses'    => fn ($q) => $q->where('status', 'proses'),
                'tasks as tugas_belum'     => fn ($q) => $q->where('status', 'belum'),
                'tasks as tugas_terlambat' => fn ($q) => $q->terlambat(),
            ])->get()
            ->each(fn ($u) => $u->persen = $u->tugas_total > 0 ? (int) round($u->tugas_selesai / $u->tugas_total * 100) : 0);
    }

    private function queryTugas(Request $request)
    {
        return Task::with(['mataKuliah', 'user'])
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%'.$request->q.'%'))
            ->when($request->filled('user'), fn ($q) => $q->where('user_id', (int) $request->user))
            ->when($request->status === 'terlambat', fn ($q) => $q->terlambat())
            ->when(array_key_exists((string) $request->status, Task::STATUS), fn ($q) => $q->where('status', $request->status))
            ->when(array_key_exists((string) $request->prioritas, Task::PRIORITAS), fn ($q) => $q->where('prioritas', $request->prioritas))
            ->orderByRaw("case status when 'selesai' then 1 else 0 end")
            ->orderBy('deadline');
    }

    private function unduhCsv(string $nama, array $kepala, array $baris)
    {
        return response()->streamDownload(function () use ($kepala, $baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $kepala);
            foreach ($baris as $b) {
                fputcsv($out, $b);
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
