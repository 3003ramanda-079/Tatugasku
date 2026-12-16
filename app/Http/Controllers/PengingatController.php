<?php

namespace App\Http\Controllers;

use App\Models\Reminder;

class PengingatController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('pengingat.index', [
            'jatuhTempo' => Reminder::jatuhTempo()->milik($user)->with('task.mataKuliah')->orderBy('tanggal_kirim')->get(),
            'mendatang'  => Reminder::aktif()->milik($user)->where('sudah_dikirim', false)
                ->whereDate('tanggal_kirim', '>', now()->toDateString())
                ->with('task.mataKuliah')->orderBy('tanggal_kirim')->limit(20)->get(),
        ]);
    }

    public function tandai(Reminder $reminder)
    {
        $this->otorisasi($reminder->task);
        $reminder->update(['sudah_dikirim' => true]);

        return back()->with('success', 'Pengingat ditandai sudah dibaca.');
    }

    public function tandaiSemua()
    {
        Reminder::jatuhTempo()->milik(auth()->user())->update(['sudah_dikirim' => true]);

        return back()->with('success', 'Semua pengingat ditandai sudah dibaca.');
    }
}
