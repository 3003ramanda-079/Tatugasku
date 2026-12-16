<?php

namespace App\Services;

use App\Models\Reminder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Pengirim pesan WhatsApp lewat Fonnte (https://fonnte.com).
 * Untuk pindah ke gateway lain (Twilio, WhatsApp Cloud API, dll.) cukup ubah method kirim().
 */
class WhatsAppService
{
    public function aktif(): bool
    {
        return filled(config('services.fonnte.token'));
    }

    /** Ubah 0812..., +62812..., 812... menjadi 62812...; null bila tidak valid. */
    public static function normalisasi(?string $nomor): ?string
    {
        $n = preg_replace('/\D+/', '', (string) $nomor);

        if ($n === '') {
            return null;
        }

        if (str_starts_with($n, '0')) {
            $n = '62'.substr($n, 1);
        } elseif (str_starts_with($n, '8')) {
            $n = '62'.$n;
        }

        return preg_match('/^62\d{8,13}$/', $n) ? $n : null;
    }

    public function kirim(string $nomor, string $pesan): bool
    {
        if (! $this->aktif()) {
            return false;
        }

        try {
            $respon = Http::withHeaders(['Authorization' => config('services.fonnte.token')])
                ->timeout(20)
                ->asForm()
                ->post(config('services.fonnte.url'), [
                    'target'      => $nomor,
                    'message'     => $pesan,
                    'countryCode' => '62',
                ]);
        } catch (Throwable $e) {
            Log::warning('WhatsApp gagal terkirim: '.$e->getMessage());

            return false;
        }

        $berhasil = $respon->successful() && $respon->json('status') === true;

        if (! $berhasil) {
            Log::warning('WhatsApp ditolak Fonnte', ['target' => $nomor, 'respon' => $respon->body()]);
        }

        return $berhasil;
    }

    public function pesanPengingat(Reminder $reminder): string
    {
        $task = $reminder->task;

        $kapan = match ($reminder->jenis) {
            'Hari-H' => 'HARI INI',
            'H-1'    => 'BESOK',
            default  => '3 HARI LAGI',
        };

        return "*PENGINGAT TUGASKU*\n\n"
            ."Halo {$task->user->name}, deadline tugas ini {$kapan}.\n\n"
            ."Judul Tugas: {$task->judul}\n"
            ."Mata Kuliah: {$task->mataKuliah->nama}\n"
            ."Deadline: ".$task->deadline->locale('id')->translatedFormat('l, d F Y')."\n"
            ."Prioritas: ".ucfirst($task->prioritas)."\n"
            ."Status: {$task->statusLabel()}\n\n"
            ."Jangan lupa menyelesaikan tugas tepat waktu.\n"
            ."Semangat belajar!";
    }
}