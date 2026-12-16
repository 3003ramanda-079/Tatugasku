<?php

namespace Tests\Feature;

use App\Models\MataKuliah;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PengingatWaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.fonnte.token' => 'token-uji', 'services.fonnte.jeda' => 0]);
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true, 'detail' => 'success'], 200)]);
    }

    private function buatUser(bool $waAktif = true): User
    {
        $u = new User();
        $u->name = 'Mahasiswa '.uniqid();
        $u->email = uniqid().'@test.test';
        $u->password = 'password123';
        $u->role = 'user';
        $u->is_active = true;
        $u->no_wa = '6281234567890';
        $u->wa_aktif = $waAktif;
        $u->save();

        return $u;
    }

    private function tugasHariIni(User $u): Task
    {
        $m = MataKuliah::create(['user_id' => $u->id, 'nama' => 'Basis Data', 'sks' => 3, 'warna' => '#2563eb']);
        $t = Task::create(['user_id' => $u->id, 'matkul_id' => $m->id, 'judul' => 'Tugas ERD', 'deadline' => now()->toDateString()]);
        $t->buatPengingat(); // deadline hari ini => hanya pengingat Hari-H

        return $t;
    }

    public function test_normalisasi_nomor(): void
    {
        $this->assertSame('628123456789', WhatsAppService::normalisasi('0812-3456-789'));
        $this->assertSame('628123456789', WhatsAppService::normalisasi('+62 812 3456 789'));
        $this->assertSame('628123456789', WhatsAppService::normalisasi('8123456789'));
        $this->assertNull(WhatsAppService::normalisasi('12345'));
        $this->assertNull(WhatsAppService::normalisasi(''));
    }

    public function test_pengingat_hari_ini_terkirim_sekali(): void
    {
        $t = $this->tugasHariIni($this->buatUser());

        $this->artisan('tugasku:kirim-wa')->assertSuccessful();
        $this->artisan('tugasku:kirim-wa')->assertSuccessful(); // dijalankan ulang, tidak boleh terkirim dua kali

        Http::assertSentCount(1);
        Http::assertSent(fn ($r) => $r['target'] === '6281234567890' && str_contains($r['message'], 'Tugas ERD'));
        $this->assertNotNull(Reminder::where('task_id', $t->id)->first()->wa_terkirim_pada);
    }

    public function test_user_yang_menonaktifkan_wa_tidak_dikirimi(): void
    {
        $this->tugasHariIni($this->buatUser(false));

        $this->artisan('tugasku:kirim-wa')->assertSuccessful();

        Http::assertNothingSent();
    }

    public function test_tugas_selesai_tidak_dikirimi(): void
    {
        $t = $this->tugasHariIni($this->buatUser());
        $t->update(['status' => 'selesai']);

        $this->artisan('tugasku:kirim-wa')->assertSuccessful();

        Http::assertNothingSent();
    }

    public function test_profil_menyimpan_nomor_wa_ternormalisasi(): void
    {
        $u = $this->buatUser(false);

        $this->actingAs($u)->patch(route('profile.update'), [
            'name' => $u->name, 'email' => $u->email, 'no_wa' => '0812 9999 0000', 'wa_aktif' => '1',
        ])->assertSessionHasNoErrors();

        $u->refresh();
        $this->assertSame('6281299990000', $u->no_wa);
        $this->assertTrue($u->wa_aktif);
    }

    public function test_nomor_tidak_valid_ditolak(): void
    {
        $u = $this->buatUser();

        $this->actingAs($u)->patch(route('profile.update'), ['name' => $u->name, 'email' => $u->email, 'no_wa' => '123'])
            ->assertSessionHasErrors('no_wa');
    }

    public function test_tombol_tes_mengirim_pesan(): void
    {
        $u = $this->buatUser();

        $this->actingAs($u)->post(route('profile.wa.tes'))->assertSessionHas('success');

        Http::assertSentCount(1);
    }
}
