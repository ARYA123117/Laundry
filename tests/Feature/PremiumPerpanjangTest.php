<?php

namespace Tests\Feature;

use App\Models\{Notifikasi, Pembayaran, Transaksi, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PremiumPerpanjangTest extends TestCase
{
    use RefreshDatabase;

    private function bayar(User $c): void
    {
        $p = Pembayaran::create(['user_id' => $c->id, 'tipe' => 'premium', 'jumlah' => 79000, 'midtrans_order_id' => 'PRM-'.uniqid()]);
        $p->tandaiLunas('qris');
    }

    private function dunia(array $cust = []): array
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a@t.id', 'password' => 'password', 'role' => 'admin']);
        $c = User::create($cust + ['name' => 'Budi', 'email' => 'c@t.id', 'password' => 'password', 'role' => 'customer']);
        return [$admin, $c];
    }

    public function test_langganan_pertama_mengaktifkan_premium_jatah_dan_memberi_kabar_ke_admin(): void
    {
        [$admin, $c] = $this->dunia();
        $this->bayar($c);
        $c = $c->fresh();

        $this->assertTrue($c->premiumAktif());
        $this->assertSame(today()->addDays(30)->toDateString(), $c->premium_until->toDateString());
        $this->assertSame(4, $c->kuotaSisa());
        $this->assertSame(79000, (int) Transaksi::where('peran', 'admin')->where('tipe', 'langganan')->sum('jumlah'));
        $this->assertTrue(Notifikasi::where('user_id', $admin->id)->where('judul', 'Langganan premium baru')->exists());
        $this->assertTrue(Notifikasi::where('user_id', $c->id)->where('judul', 'Premium aktif')->exists());
    }

    public function test_perpanjangan_menambah_masa_uang_admin_dan_jatah_antar_jemput(): void
    {
        [$admin, $c] = $this->dunia();
        $this->bayar($c);
        $this->bayar($c->fresh());
        $c = $c->fresh();

        $this->assertSame(today()->addDays(60)->toDateString(), $c->premium_until->toDateString());
        $this->assertSame(8, $c->kuotaTotal());
        $this->assertSame(8, $c->kuotaSisa());
        $this->assertSame(158000, (int) Transaksi::where('peran', 'admin')->where('tipe', 'langganan')->sum('jumlah'));
        $this->assertTrue(Notifikasi::where('user_id', $admin->id)->where('judul', 'Perpanjangan premium')->exists());
        $this->assertTrue(Notifikasi::where('user_id', $c->id)->where('judul', 'Premium diperpanjang')->exists());
    }

    public function test_langganan_baru_setelah_berakhir_menghitung_jatah_dari_awal(): void
    {
        [, $c] = $this->dunia(['premium_until' => today()->subDay(), 'premium_kuota_total' => 5, 'premium_kuota_mulai' => now()->subDays(40)]);
        $this->bayar($c);
        $c = $c->fresh();

        $this->assertSame(today()->addDays(30)->toDateString(), $c->premium_until->toDateString());
        $this->assertSame(4, $c->kuotaTotal());
        $this->assertSame(4, $c->kuotaSisa());
    }

    public function test_akun_lama_tanpa_catatan_jatah_dialihkan_saat_perpanjang(): void
    {
        [, $c] = $this->dunia(['premium_until' => today()->addDays(5)]); // data lama: jatah bulanan
        $this->assertSame(4, $c->kuotaSisa());
        $this->bayar($c);
        $c = $c->fresh();

        $this->assertSame(8, $c->kuotaTotal());
        $this->assertSame(8, $c->kuotaSisa());
        $this->assertSame(today()->addDays(35)->toDateString(), $c->premium_until->toDateString());
    }
}
