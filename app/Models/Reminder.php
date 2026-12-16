<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'task_id',
        'jenis',
        'tanggal_kirim',
        'sudah_dikirim',
        'wa_terkirim_pada',
        'wa_status',
        'wa_pesan_error',
    ];

    protected $casts = [
        'tanggal_kirim' => 'date',
        'sudah_dikirim' => 'boolean',
        'wa_terkirim_pada' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function scopeMilik($query, User $user)
    {
        return $user->isAdmin()
            ? $query
            : $query->whereHas('task', fn ($q) => $q->where('user_id', $user->id));
    }

    public function scopeAktif($query)
    {
        return $query->whereHas('task', fn ($q) => $q->where('status', '!=', 'selesai'));
    }

    public function scopeJatuhTempo($query)
    {
        return $query->aktif()
            ->where('sudah_dikirim', false)
            ->whereDate('tanggal_kirim', '<=', now()->toDateString());
    }
}
