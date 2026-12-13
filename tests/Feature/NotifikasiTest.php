<?php

namespace Tests\Feature;

use App\Models\{Notifikasi, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create(['name' => ucfirst($role), 'email' => "$role@t.id", 'password' => 'password', 'role' => $role, 'aktif' => true]);
    }

    public function test_notifikasi_bekerja_di_dashboard_semua_peran(): void
    {
        foreach (['admin', 'customer', 'mitra', 'kurir'] as $role) {
            $u = $this->user($role);
            Notifikasi::kirim($u, 'Halo '.$role, 'Isi uji', route('dashboard'));
            $this->actingAs($u)->get('/dashboard')->assertOk();
            $this->actingAs($u)->get('/notifikasi')->assertOk()->assertSee('Halo '.$role);
            $this->actingAs($u)->getJson('/notifikasi/count')->assertOk()->assertJsonPath('n', 1);
            $this->actingAs($u)->getJson('/notifikasi/terbaru')->assertOk()->assertJsonPath('items.0.judul', 'Halo '.$role);
        }
    }

    public function test_count_mengirim_notifikasi_baru_untuk_toast(): void
    {
        $u = $this->user('customer');
        Notifikasi::kirim($u, 'Satu');
        $awal = (int) $this->actingAs($u)->getJson('/notifikasi/count')->json('max');
        Notifikasi::kirim($u, 'Dua');
        $this->actingAs($u)->getJson('/notifikasi/count?after='.$awal)->assertOk()->assertJsonPath('baru.0.judul', 'Dua');
    }

    public function test_teks_panjang_dipotong_dan_tidak_menghilang(): void
    {
        $u = $this->user('admin');
        Notifikasi::kirim($u, str_repeat('J', 400), str_repeat('x', 2000), route('dashboard'));
        $n = Notifikasi::firstOrFail();
        $this->assertLessThanOrEqual(240, mb_strlen($n->judul));
        $this->assertLessThanOrEqual(480, mb_strlen($n->isi));
    }

    public function test_tautan_disimpan_relatif_dan_buka_menandai_dibaca(): void
    {
        $u = $this->user('mitra');
        Notifikasi::kirim($u, 'Tes', null, 'http://domain-lama.test:9999/dashboard?x=1');
        $n = Notifikasi::firstOrFail();
        $this->assertSame('/dashboard?x=1', $n->url);
        $this->actingAs($u)->get("/notifikasi/{$n->id}")->assertRedirect('/dashboard?x=1');
        $this->assertNotNull($n->fresh()->dibaca_at);
    }

    public function test_hapus_hanya_milik_sendiri_dan_hapus_yang_sudah_dibaca(): void
    {
        $a = $this->user('customer');
        $b = $this->user('mitra');
        Notifikasi::kirim($a, 'Milik A');
        $n = Notifikasi::firstOrFail();
        $this->actingAs($b)->delete("/notifikasi/{$n->id}")->assertForbidden();
        $this->actingAs($a)->post('/notifikasi/baca-semua');
        $this->actingAs($a)->post('/notifikasi/hapus-dibaca')->assertRedirect();
        $this->assertSame(0, Notifikasi::count());
    }

    public function test_halaman_komplain_tampil_untuk_semua_peran(): void
    {
        foreach (['admin', 'customer', 'mitra'] as $role) {
            $this->actingAs($this->user($role))->get('/komplain')->assertOk();
        }
    }
}
