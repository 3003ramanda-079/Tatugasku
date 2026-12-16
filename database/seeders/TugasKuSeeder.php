<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\DataContoh;
use Illuminate\Database\Seeder;

class TugasKuSeeder extends Seeder
{
    public function run(): void
    {
        $this->akun('Administrator', 'admin@tugasku.test', 'admin');
        DataContoh::isi($this->akun('Mahasiswa Demo', 'mahasiswa@tugasku.test', 'user'));
    }

    private function akun(string $nama, string $email, string $role): User
    {
        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = new User();
            $user->name = $nama;
            $user->email = $email;
            $user->password = 'password123';
            $user->role = $role;
            $user->is_active = true;
            $user->save();
        }

        return $user;
    }
}
