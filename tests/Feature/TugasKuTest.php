<?php

namespace Tests\Feature;

use App\Models\MataKuliah;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TugasKuTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role = 'user'): User
    {
        $u = new User();
        $u->name = 'Tester '.$role;
        $u->email = $role.uniqid().'@test.test';
        $u->password = 'password123';
        $u->role = $role;
        $u->is_active = true;
        $u->save();

        return $u;
    }

    private function buatTugas(User $u): Task
    {
        $m = MataKuliah::create(['user_id' => $u->id, 'nama' => 'Matkul '.uniqid(), 'sks' => 2, 'warna' => '#2563eb']);

        return Task::create(['user_id' => $u->id, 'matkul_id' => $m->id, 'judul' => 'Tugas uji', 'deadline' => now()->addDays(2)->toDateString()]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_user_bisa_buka_dashboard(): void
    {
        $this->actingAs($this->buatUser())->get('/dashboard')->assertOk();
    }

    public function test_user_tidak_bisa_melihat_tugas_orang_lain(): void
    {
        $tugas = $this->buatTugas($this->buatUser());

        $this->actingAs($this->buatUser())->get(route('tugas.show', $tugas))->assertForbidden();
    }

    public function test_admin_bisa_melihat_tugas_siapa_saja(): void
    {
        $tugas = $this->buatTugas($this->buatUser());

        $this->actingAs($this->buatUser('admin'))->get(route('tugas.show', $tugas))->assertOk();
    }

    public function test_user_tidak_bisa_masuk_manajemen_user(): void
    {
        $this->actingAs($this->buatUser())->get('/users')->assertForbidden();
    }

    public function test_menambah_tugas_membuat_pengingat(): void
    {
        $u = $this->buatUser();
        $m = MataKuliah::create(['user_id' => $u->id, 'nama' => 'Basis Data', 'sks' => 3, 'warna' => '#7c3aed']);

        $this->actingAs($u)->post(route('tugas.store'), [
            'matkul_id' => $m->id, 'judul' => 'ERD', 'deadline' => now()->addDays(5)->toDateString(),
            'prioritas' => 'tinggi', 'status' => 'belum',
        ])->assertRedirect(route('tugas.index'));

        $task = Task::first();
        $this->assertNotNull($task);
        $this->assertSame(3, $task->reminders()->count()); // H-3, H-1, Hari-H
    }

    public function test_tidak_bisa_memakai_mata_kuliah_milik_orang_lain(): void
    {
        $a = $this->buatUser();
        $m = MataKuliah::create(['user_id' => $a->id, 'nama' => 'Rahasia', 'sks' => 2, 'warna' => '#2563eb']);

        $this->actingAs($this->buatUser())->post(route('tugas.store'), [
            'matkul_id' => $m->id, 'judul' => 'X', 'deadline' => now()->toDateString(), 'prioritas' => 'sedang', 'status' => 'belum',
        ])->assertSessionHasErrors('matkul_id');
    }

    public function test_menyelesaikan_tugas_menghapus_pengingat(): void
    {
        $u = $this->buatUser();
        $t = $this->buatTugas($u);
        $t->buatPengingat();

        $this->actingAs($u)->patch(route('tugas.status', $t), ['status' => 'selesai'])->assertRedirect();

        $this->assertSame('selesai', $t->fresh()->status);
        $this->assertSame(0, $t->reminders()->count());
    }

    public function test_mata_kuliah_dengan_tugas_tidak_bisa_dihapus(): void
    {
        $u = $this->buatUser();
        $t = $this->buatTugas($u);

        $this->actingAs($u)->delete(route('matkul.destroy', $t->mataKuliah))->assertSessionHas('error');
        $this->assertNotNull(MataKuliah::find($t->matkul_id));
    }
}
