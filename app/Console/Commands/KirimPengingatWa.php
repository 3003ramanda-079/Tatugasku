<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;

class KirimPengingatWa extends Command
{
    protected $signature = 'tugasku:kirim-wa {--dry-run : Tampilkan daftar pesan tanpa mengirim}';

    protected $description = 'Kirim pengingat deadline ke WhatsApp mahasiswa';

    public function handle(WhatsAppService $wa): int
    {
        if (! $wa->aktif() && ! $this->option('dry-run')) {
            $this->error('FONNTE_TOKEN belum diisi di file .env');

            return self::FAILURE;
        }

        $daftar = Reminder::aktif()
            ->whereIn('wa_status', ['menunggu', 'gagal'])
            ->whereNull('wa_terkirim_pada')
            ->whereDate('tanggal_kirim', now()->toDateString())
            ->whereHas('task.user', fn ($q) => $q
                ->where('is_active', true)
                ->where('wa_aktif', true)
                ->whereNotNull('no_wa'))
            ->with('task.user', 'task.mataKuliah')
            ->get();

        $this->info("Pengingat yang perlu dikirim: {$daftar->count()}");

        $terkirim = 0;
        $gagal = 0;

        foreach ($daftar as $reminder) {
            $user = $reminder->task->user;

            if ($this->option('dry-run')) {
                $this->line("- {$user->name} ({$user->no_wa}): {$reminder->task->judul} [{$reminder->jenis}]");
                continue;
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

                $terkirim++;
                $this->info("TERKIRIM: {$user->name}");
            } else {
                $reminder->update([
                    'wa_status' => 'gagal',
                    'wa_pesan_error' => 'Pengiriman gagal. Periksa token, koneksi, dan respons Fonnte.',
                ]);

                $gagal++;
                $this->error("GAGAL: {$user->name}");
            }

            $jeda = (int) config('services.fonnte.jeda', 2);

            if ($jeda > 0) {
                sleep($jeda);
            }
        }

        if (! $this->option('dry-run')) {
            $this->info("Terkirim: {$terkirim}, gagal: {$gagal}");
        }

        return self::SUCCESS;
    }
}