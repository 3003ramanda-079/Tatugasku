<?php

namespace App\Providers;

use App\Models\Reminder;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Notifikasi pengingat (lonceng di topbar + badge sidebar).
        View::composer('layouts.tugasku', function ($view) {
            $user = auth()->user();
            $daftar = collect();

            if ($user && ! $user->isAdmin()) {
                $daftar = Reminder::jatuhTempo()->milik($user)
                    ->with('task.mataKuliah')->orderBy('tanggal_kirim')->limit(30)->get();
            }

            $view->with('notifJumlah', $daftar->count())->with('notifDaftar', $daftar->take(5));
        });
    }
}
