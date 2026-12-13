<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PremiumAkunTest extends TestCase
{
    use RefreshDatabase;

    public function test_premium_berhenti_saat_akun_dinonaktifkan_dan_tampil_di_admin(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a@t.id', 'password' => 'password', 'role' => 'admin']);
        $c = User::create(['name' => 'Budi', 'email' => 'b@t.id', 'password' => 'password', 'role' => 'customer', 'premium_until' => today()->addDays(10)]);
        $biasa = User::create(['name' => 'Sari', 'email' => 's@t.id', 'password' => 'password', 'role' => 'customer']);

        $this->assertTrue($c->premiumAktif());
        $this->assertSame('bukan', $biasa->premiumStatus());
        $this->actingAs($admin)->get(route('pengguna.index'))->assertOk()->assertSee('Premium · s.d.')->assertSee('Reguler');

        $this->actingAs($admin)->post(route('pengguna.aktif', $c))->assertRedirect();
        $c = $c->fresh();
        $this->assertFalse($c->premiumAktif(), 'akun nonaktif: premium berhenti');
        $this->assertSame('dihentikan', $c->premiumStatus());
        $this->actingAs($admin)->get(route('pengguna.index'))->assertOk()->assertSee('Premium dihentikan');

        $this->actingAs($admin)->post(route('pengguna.aktif', $c))->assertRedirect();
        $this->assertTrue($c->fresh()->premiumAktif(), 'diaktifkan lagi sebelum berakhir: premium berlaku kembali');
    }
}
