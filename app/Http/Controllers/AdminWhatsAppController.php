<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\User;
use App\Services\WhatsAppService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminWhatsAppController extends Controller
{
    public function index(Request $request)
    {
        $query = Reminder::with(['task.user', 'task.mataKuliah']);

        if ($request->filled('status')) {
            $query->where('wa_status', $request->status);
        }

        if ($request->filled('q')) {
            $cari = $request->q;

            $query->whereHas('task.user', function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                  ->orWhere('no_wa', 'like', "%{$cari}%");
            });
        }

        $reminders = $query
            ->orderByDesc('tanggal_kirim')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $statistik = [
            'menunggu' => Reminder::where('wa_status', 'menunggu')->count(),
            'terkirim' => Reminder::where('wa_status', 'terkirim')->count(),
            'gagal' => Reminder::where('wa_status', 'gagal')->count(),
            'mahasiswa' => User::where('role', 'user')->where('is_active', true)->count(),
            'nomor_wa' => User::where('role', 'user')
                ->where('is_active', true)
                ->whereNotNull('no_wa')
                ->where('no_wa', '!=', '')
                ->count(),
        ];

        return view('admin.whatsapp', compact('reminders', 'statistik'));
    }

    public function exportPdf(Request $request)
    {
        $query = Reminder::with(['task.user', 'task.mataKuliah']);

        if ($request->filled('status') && in_array($request->status, ['menunggu', 'terkirim', 'gagal'])) {
            $query->where('wa_status', $request->status);
        }

        if ($request->filled('q')) {
            $cari = $request->q;

            $query->whereHas('task.user', function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                  ->orWhere('no_wa', 'like', "%{$cari}%");
            });
        }

        $reminders = $query
            ->orderByDesc('tanggal_kirim')
            ->orderByDesc('id')
            ->get();

        $statistik = [
            'menunggu' => $reminders->where('wa_status', 'menunggu')->count(),
            'terkirim' => $reminders->where('wa_status', 'terkirim')->count(),
            'gagal' => $reminders->where('wa_status', 'gagal')->count(),
            'total' => $reminders->count(),
        ];

        $pdf = Pdf::loadView('admin.whatsapp-pdf', compact('reminders', 'statistik'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-monitoring-whatsapp-' . now()->format('Ymd-His') . '.pdf');
    }
    public function kirimUlang(Reminder $reminder, WhatsAppService $wa)
    {
        if ($reminder->wa_status !== 'gagal' || $reminder->wa_terkirim_pada) {
            return back()->with('error', 'Hanya pesan gagal yang belum pernah terkirim yang dapat dikirim ulang.');
        }

        $reminder->load(['task.user', 'task.mataKuliah']);

        $user = $reminder->task?->user;

        if (! $user || ! $user->is_active || ! $user->wa_aktif || ! $user->no_wa) {
            return back()->with('error', 'Data mahasiswa atau nomor WhatsApp tidak aktif/lengkap.');
        }

        if (! $wa->aktif()) {
            return back()->with('error', 'Token Fonnte belum tersedia.');
        }

        $berhasil = $wa->kirim(
            $user->no_wa,
            $wa->pesanPengingat($reminder)
        );

        if ($berhasil) {
            $reminder->update([
                'wa_status' => 'terkirim',
                'wa_terkirim_pada' => now(),
                'wa_pesan_error' => null,
            ]);

            return back()->with('success', 'Pesan WhatsApp berhasil dikirim ulang.');
        }

        $reminder->update([
            'wa_status' => 'gagal',
            'wa_pesan_error' => 'Pengiriman ulang gagal. Periksa koneksi, token, dan respons Fonnte.',
        ]);

        return back()->with('error', 'Pengiriman ulang gagal.');
    }
}