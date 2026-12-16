<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $fillable = ['user_id', 'kode', 'nama', 'dosen', 'sks', 'semester', 'hari', 'jam', 'warna'];

    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public const WARNA = ['#2563eb', '#7c3aed', '#db2777', '#dc2626', '#ea580c', '#ca8a04', '#16a34a', '#0d9488', '#0891b2', '#475569'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'matkul_id');
    }

    public function scopeMilik($query, User $user)
    {
        return $user->isAdmin() ? $query : $query->where('user_id', $user->id);
    }
}
