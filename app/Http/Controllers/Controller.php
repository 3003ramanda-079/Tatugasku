<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;

abstract class Controller
{
    /** Pastikan data milik akun yang login (admin boleh semua). */
    protected function otorisasi(Model $model): void
    {
        $user = auth()->user();

        abort_unless($user->isAdmin() || $model->user_id === $user->id, 403, 'Data ini bukan milik Anda.');
    }
}
