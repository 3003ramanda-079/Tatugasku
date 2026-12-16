<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /** Query tugas dengan filter dari URL (dipakai daftar dan ekspor CSV). */
    private function query(Request $request)
    {
        $user = auth()->user();

        return Task::milik($user)->with(['mataKuliah', 'user'])
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%'.$request->q.'%'))
            ->when($request->filled('status') && $request->status === 'terlambat', fn ($q) => $q->terlambat())
            ->when($request->filled('status') && array_key_exists($request->status, Task::STATUS), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('prioritas') && array_key_exists($request->prioritas, Task::PRIORITAS), fn ($q) => $q->where('prioritas', $request->prioritas))
            ->when($request->filled('matkul'), fn ($q) => $q->where('matkul_id', (int) $request->matkul))
            ->orderByRaw("case status when 'selesai' then 1 else 0 end")
            ->orderBy('deadline');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $semua = fn () => Task::milik($user);

        return view('tugas.index', [
            'tasks'  => $this->query($request)->paginate(10)->withQueryString(),
            'matkul' => MataKuliah::milik($user)->orderBy('nama')->get(),
            'stat'   => [
                'total'     => $semua()->count(),
                'belum'     => $semua()->where('status', 'belum')->count(),
                'proses'    => $semua()->where('status', 'proses')->count(),
                'selesai'   => $semua()->where('status', 'selesai')->count(),
                'terlambat' => $semua()->terlambat()->count(),
            ],
        ]);
    }

    public function create()
    {
        return view('tugas.form', [
            'task'   => new Task(['prioritas' => 'sedang', 'status' => 'belum', 'deadline' => now()->addDays(3)]),
            'matkul' => MataKuliah::where('user_id', auth()->id())->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, auth()->id());
        $data['user_id'] = auth()->id();
        $data['selesai_pada'] = $data['status'] === 'selesai' ? now() : null;

        $task = Task::create($data);
        $task->buatPengingat();

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show(Task $task)
    {
        $this->otorisasi($task);

        return view('tugas.show', ['task' => $task->load('mataKuliah', 'user', 'reminders')]);
    }

    public function edit(Task $task)
    {
        $this->otorisasi($task);

        return view('tugas.form', [
            'task'   => $task,
            'matkul' => MataKuliah::where('user_id', $task->user_id)->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $this->otorisasi($task);

        $data = $this->validasi($request, $task->user_id);
        $data['selesai_pada'] = $data['status'] === 'selesai' ? ($task->selesai_pada ?? now()) : null;

        $task->update($data);
        $task->buatPengingat();

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function status(Request $request, Task $task)
    {
        $this->otorisasi($task);

        $request->validate(['status' => ['required', Rule::in(array_keys(Task::STATUS))]]);

        $task->update([
            'status'       => $request->status,
            'selesai_pada' => $request->status === 'selesai' ? now() : null,
        ]);
        $task->buatPengingat();

        return back()->with('success', 'Status tugas diperbarui: '.$task->statusLabel().'.');
    }

    public function destroy(Task $task)
    {
        $this->otorisasi($task);
        $task->delete(); // pengingat ikut terhapus (cascade)

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }

    /** Halaman kalender deadline. */
    public function kalender()
    {
        return view('kalender.index');
    }

    /** Sumber data FullCalendar. */
    public function events(Request $request)
    {
        $events = Task::milik(auth()->user())->with('mataKuliah')->get()->map(fn (Task $t) => [
            'id'    => $t->id,
            'title' => ($t->status === 'selesai' ? '✔ ' : '').$t->judul,
            'start' => $t->deadline->toDateString(),
            'allDay' => true,
            'url'   => route('tugas.show', $t),
            'color' => $t->status === 'selesai' ? '#9ca3af' : ($t->mataKuliah->warna ?? '#2563eb'),
        ]);

        return response()->json($events);
    }

    /** Ekspor daftar tugas (sesuai filter) ke CSV yang bisa dibuka di Excel. */
    public function export(Request $request)
    {
        $tasks = $this->query($request)->get();

        return response()->streamDownload(function () use ($tasks) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Judul', 'Mata Kuliah', 'Deadline', 'Prioritas', 'Status', 'Deskripsi']);
            foreach ($tasks as $t) {
                fputcsv($out, [$t->judul, $t->mataKuliah->nama, $t->deadline->format('d/m/Y'), ucfirst($t->prioritas), $t->statusLabel(), $t->deskripsi]);
            }
            fclose($out);
        }, 'tugas-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validasi(Request $request, int $pemilikId): array
    {
        return $request->validate([
            'matkul_id' => ['required', Rule::exists('mata_kuliah', 'id')->where('user_id', $pemilikId)],
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:2000',
            'link'      => 'nullable|url|max:255',
            'deadline'  => 'required|date',
            'prioritas' => ['required', Rule::in(array_keys(Task::PRIORITAS))],
            'status'    => ['required', Rule::in(array_keys(Task::STATUS))],
        ], [
            'matkul_id.required' => 'Mata kuliah wajib dipilih.',
            'matkul_id.exists'   => 'Mata kuliah tidak valid.',
            'judul.required'     => 'Judul tugas wajib diisi.',
            'deadline.required'  => 'Deadline wajib diisi.',
            'deadline.date'      => 'Format deadline tidak valid.',
            'link.url'           => 'Link harus berupa URL yang valid (diawali http/https).',
        ]);
    }
}
