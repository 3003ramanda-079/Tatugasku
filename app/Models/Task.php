<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['user_id', 'matkul_id', 'judul', 'deskripsi', 'link', 'deadline', 'prioritas', 'status', 'selesai_pada'];

    protected $casts = [
        'deadline'     => 'date',
        'selesai_pada' => 'datetime',
    ];

    public const PRIORITAS = ['rendah' => 'success', 'sedang' => 'warning', 'tinggi' => 'danger'];

    public const STATUS = [
        'belum'   => ['Belum Dikerjakan', 'secondary'],
        'proses'  => ['Sedang Dikerjakan', 'primary'],
        'selesai' => ['Selesai', 'success'],
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'matkul_id');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function scopeMilik($query, User $user)
    {
        return $user->isAdmin() ? $query : $query->where('user_id', $user->id);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', '!=', 'selesai');
    }

    public function scopeTerlambat($query)
    {
        return $query->aktif()->whereDate('deadline', '<', now()->toDateString());
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status][0] ?? $this->status;
    }

    public function statusWarna(): string
    {
        return self::STATUS[$this->status][1] ?? 'secondary';
    }

    public function prioritasWarna(): string
    {
        return self::PRIORITAS[$this->prioritas] ?? 'secondary';
    }

    /** Selisih hari menuju deadline (negatif bila sudah lewat). */
    public function sisaHari(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->deadline->copy()->startOfDay(), false);
    }

    /** Label urgensi berdasarkan sisa hari: ['label' => ..., 'warna' => bootstrap color]. */
    public function urgensi(): array
    {
        if ($this->status === 'selesai') {
            return ['label' => 'Selesai', 'warna' => 'success'];
        }

        $s = $this->sisaHari();

        if ($s < 0)   return ['label' => 'Terlambat '.abs($s).' hari', 'warna' => 'danger'];
        if ($s === 0) return ['label' => 'Hari ini', 'warna' => 'warning'];
        if ($s <= 3)  return ['label' => "H-{$s}", 'warna' => 'warning'];

        return ['label' => "{$s} hari lagi", 'warna' => 'info'];
    }

    /** Buat ulang pengingat H-3, H-1, dan hari-H (yang tanggalnya sudah lewat dilewati). */
    public function buatPengingat(): void
    {
        $this->reminders()->delete();

        if ($this->status === 'selesai') {
            return;
        }

        $hariIni = now()->startOfDay();

        foreach (['H-3' => 3, 'H-1' => 1, 'Hari-H' => 0] as $jenis => $selisih) {
            $tanggal = $this->deadline->copy()->startOfDay()->subDays($selisih);
            if ($tanggal->greaterThanOrEqualTo($hariIni)) {
                $this->reminders()->create(['jenis' => $jenis, 'tanggal_kirim' => $tanggal->toDateString()]);
            }
        }
    }
}
