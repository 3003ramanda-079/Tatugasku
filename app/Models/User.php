<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'no_wa', 'wa_aktif'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function mataKuliah(): HasMany
    {
        return $this->hasMany(MataKuliah::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function fotoUrl(): ?string
    {
        if (! $this->foto || ! is_file(public_path($this->foto))) {
            return null;
        }

        return asset($this->foto);
    }

    public function inisial(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }
}
