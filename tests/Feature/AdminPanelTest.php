<?php

namespace Tests\Feature;

use App\Models\MataKuliah;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role = 'user'): User
    {
        $u = new User();
        $u->name = 'Tester '.$role.' '.uniqid();
        $u->email = $role.uniqid().'@test.test';
        $u->password = 'password123';
        $u->role = $role;
        $u->is_active = true;
        $u->save();

        return $u;
    }

    private function buatTugas(User $u, string $status = 'belum'): Task
    {
        $m = MataKuliah::create(['user_id' => $u->id, 'nama' => 'Matkul '.uniqid(), 'sks' => 2, 'warna' => '#2563eb']);

        return Task::create(['user_id' => $u->id, 'matkul_id' => $m->id, 'judul' => 'Tugas uji', 'deadline' => now()->addDays(2)->toDateString(), 'status' => $status]);
    }

    public function test_admin_diarahkan_ke_dashboard_admin(): void
    {
        $this->actingAs($this->buatUser('admin'))->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_tidak_bisa_masuk_panel_admin(): void
    {
        $user = $this->buatUser();

        foreach (['/admin', '/admin/tugas', '/admin/mata-kuliah', '/admin/laporan'] as $url) {
            $this->actingAs($user)->get($url)->assertForbidden();
        }
    }

    public function test_halaman_admin_bisa_dibuka(): void
    {
        $mhs = $this->buatUser();
        $this->buatTugas($mhs);
        $this->buatTugas($mhs, 'selesai');
        $admin = $this->buatUser('admin');

        foreach (['/admin', '/admin/tugas', '/admin/mata-kuliah', '/admin/laporan', '/admin/mahasiswa/'.$mhs->id] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_bisa_menyaring_tugas_per_mahasiswa(): void
    {
        $a = $this->buatUser();
        $b = $this->buatUser();
        $this->buatTugas($a);
        $this->buatTugas($b);

        $this->actingAs($this->buatUser('admin'))->get('/admin/tugas?user='.$a->id)
            ->assertOk()->assertSee($a->name)->assertDontSee($b->name);
    }

    public function test_admin_bisa_menghapus_tugas_mahasiswa(): void
    {
        $tugas = $this->buatTugas($this->buatUser());

        $this->actingAs($this->buatUser('admin'))->delete(route('admin.tugas.destroy', $tugas))->assertRedirect();

        $this->assertNull(Task::find($tugas->id));
    }

    public function test_ekspor_csv_admin(): void
    {
        $this->buatTugas($this->buatUser());

        $this->actingAs($this->buatUser('admin'))->get('/admin/tugas/export')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->actingAs($this->buatUser('admin'))->get('/admin/laporan/export')->assertOk();
    }
}
