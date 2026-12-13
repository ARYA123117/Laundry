<?php

namespace Tests\Feature;

use App\Models\{Delivery, Komplain, Layanan, Order, Pembayaran, Transaksi, User};
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB, Hash, Notification};
use Tests\Concerns\FakeMidtrans;
use Tests\TestCase;

class PaymentAndExtrasTest extends TestCase
{
    use RefreshDatabase, FakeMidtrans;

    private function dunia(): array
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a@t.id', 'password' => 'password', 'role' => 'admin']);
        $cust = User::create(['name' => 'Budi', 'email' => 'c@t.id', 'password' => 'password', 'role' => 'customer', 'phone' => '0811']);
        $mitra = User::create(['name' => 'Mitra', 'email' => 'm@t.id', 'password' => 'password', 'role' => 'mitra', 'phone' => '0822']);
        $mitra->profile()->create(['nama_toko' => 'Toko Bersih', 'alamat' => 'Jl. Kampus 1', 'lat' => -7.12, 'lng' => 112.72]);
        $layanan = Layanan::create(['mitra_id' => $mitra->id, 'nama' => 'Cuci Kering', 'harga_per_kg' => 6000]);
        $kurir = User::create(['name' => 'Rian', 'email' => 'k@t.id', 'password' => 'password', 'role' => 'kurir', 'phone' => '0833']);
        return [$admin, $cust, $mitra, $kurir, $layanan];
    }

    private function order(User $cust, User $mitra, Layanan $l, array $o = []): Order
    {
        static $n = 0; $n++;
        return Order::create($o + [
            'kode' => 'CC-X'.str_pad((string) $n, 5, '0', STR_PAD_LEFT), 'customer_id' => $cust->id, 'mitra_id' => $mitra->id, 'layanan_id' => $l->id,
            'nama_pemesan' => 'Budi', 'telepon' => '0811', 'metode' => 'antar_jemput', 'alamat' => 'Kos Melati', 'lat' => -7.125, 'lng' => 112.725, 'jarak_km' => 0.8,
            'tarif_kg' => 6000, 'berat_estimasi' => 3, 'berat_final' => 3, 'harga_layanan' => 18000, 'ongkir' => 10000, 'ongkir_leg' => 5000, 'total' => 28000, 'status' => 'dicuci',
        ]);
    }

    public function test_premium_aktif_hanya_setelah_pembayaran_lunas_dan_webhook_idempoten(): void
    {
        [, $cust] = $this->dunia();
        $this->fakeMidtrans();
        $this->actingAs($cust)->get('/premium')->assertOk()->assertSee('Bayar dan aktifkan premium');
        $this->actingAs($cust)->postJson('/premium/bayar')->assertOk()->assertJson(['token' => 'tok-abc']);
        $p = Pembayaran::where('tipe', 'premium')->firstOrFail();
        $this->assertEquals(79000, $p->jumlah);
        $this->assertFalse($cust->fresh()->premiumAktif(), 'belum bayar, belum aktif');

        $this->kirimWebhook($p, 'pending')->assertOk();
        $this->assertFalse($cust->fresh()->premiumAktif());
        $this->kirimWebhook($p, 'settlement')->assertOk();
        $this->kirimWebhook($p, 'settlement')->assertOk(); // Midtrans bisa mengirim ulang
        $this->assertTrue($cust->fresh()->premiumAktif());
        $this->assertEquals(1, Transaksi::where('tipe', 'langganan')->count());
        $this->assertEquals(79000, (int) Transaksi::where('tipe', 'langganan')->sum('jumlah'));
        $this->assertEquals(today()->addDays(30)->toDateString(), $cust->fresh()->premium_until->toDateString());
    }

    public function test_webhook_menolak_signature_palsu_dan_mengabaikan_nominal_tidak_cocok(): void
    {
        [, $cust] = $this->dunia();
        $this->fakeMidtrans();
        $this->actingAs($cust)->postJson('/premium/bayar')->assertOk();
        $p = Pembayaran::firstOrFail();
        $this->kirimWebhook($p, 'settlement', null, 'kunci-salah')->assertForbidden();
        $this->kirimWebhook($p, 'settlement', 1000)->assertOk();
        $this->assertEquals('pending', $p->fresh()->status);
        $this->assertFalse($cust->fresh()->premiumAktif());
    }

    public function test_sinkron_menanyakan_status_ke_midtrans_untuk_localhost(): void
    {
        [, $cust] = $this->dunia();
        $this->fakeMidtrans(['status_code' => '200', 'transaction_status' => 'settlement', 'fraud_status' => 'accept', 'payment_type' => 'gopay', 'gross_amount' => '79000.00']);
        $res = $this->actingAs($cust)->postJson('/premium/bayar')->assertOk()->json();
        $this->actingAs($cust)->postJson($res['sinkron'])->assertOk()->assertJson(['status' => 'lunas']);
        $this->assertTrue($cust->fresh()->premiumAktif());
    }

    public function test_tanpa_kunci_midtrans_pembayaran_ditolak_dengan_pesan_jelas(): void
    {
        [, $cust] = $this->dunia();
        config(['midtrans.server_key' => null, 'midtrans.client_key' => null]);
        $this->actingAs($cust)->postJson('/premium/bayar')->assertStatus(503)->assertJsonFragment(['message' => 'Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di .env.']);
    }

    public function test_cucian_tidak_bisa_diserahkan_sebelum_lunas(): void
    {
        [, $cust, $mitra, $kurir, $l] = $this->dunia();
        $this->fakeMidtrans();
        // antar sendiri: mitra tidak boleh menyerahkan sebelum lunas
        $o = $this->order($cust, $mitra, $l, ['metode' => 'antar_sendiri', 'status' => 'siap']);
        $this->actingAs($mitra)->post("/orders/{$o->id}/aksi", ['aksi' => 'diambil'])->assertForbidden();
        $this->actingAs($cust)->postJson("/orders/{$o->id}/bayar")->assertOk();
        $this->kirimWebhook(Pembayaran::where('order_id', $o->id)->firstOrFail())->assertOk();
        $this->actingAs($mitra)->post("/orders/{$o->id}/aksi", ['aksi' => 'diambil'])->assertRedirect();
        $this->assertEquals('selesai', $o->fresh()->status);

        // antar jemput: tugas antar tertahan sampai lunas, lalu terbuka untuk kurir
        $o2 = $this->order($cust, $mitra, $l, ['status' => 'dicuci']);
        $this->actingAs($mitra)->post("/orders/{$o2->id}/aksi", ['aksi' => 'siap'])->assertRedirect();
        $antar = Delivery::where('order_id', $o2->id)->where('tipe', 'antar')->firstOrFail();
        $this->assertEquals('tertunda', $antar->status);
        $this->actingAs($kurir)->getJson('/tugas/count')->assertJson(['n' => 0]);
        $this->actingAs($kurir)->post("/tugas/{$antar->id}/ambil")->assertSessionHasErrors('ambil');
        $this->actingAs($cust)->postJson("/orders/{$o2->id}/bayar")->assertOk();
        $this->kirimWebhook(Pembayaran::where('order_id', $o2->id)->firstOrFail())->assertOk();
        $this->assertEquals('tersedia', $antar->fresh()->status);
        $this->actingAs($kurir)->getJson('/tugas/count')->assertJson(['n' => 1]);
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $kurir->id)->where('judul', 'Tugas antar baru')->exists());
    }

    public function test_pembayaran_hanya_oleh_pemilik_dan_setelah_ditimbang(): void
    {
        [, $cust, $mitra, , $l] = $this->dunia();
        $lain = User::create(['name' => 'Lain', 'email' => 'l@t.id', 'password' => 'password', 'role' => 'customer']);
        $this->fakeMidtrans();
        $o = $this->order($cust, $mitra, $l, ['status' => 'dicuci']);
        $this->actingAs($lain)->postJson("/orders/{$o->id}/bayar")->assertForbidden();
        $baru = $this->order($cust, $mitra, $l, ['status' => 'diterima']);
        $this->actingAs($cust)->postJson("/orders/{$baru->id}/bayar")->assertStatus(422);
        $this->actingAs($cust)->get("/orders/{$o->id}")->assertOk()->assertSee('Bayar sekarang');
        $this->actingAs($mitra)->get("/orders/{$o->id}")->assertOk()->assertSee('Menunggu pembayaran customer');
    }

    public function test_banding_komplain_ke_admin_dan_ongkos_tetap_dari_mitra(): void
    {
        [$admin, $cust, $mitra, , $l] = $this->dunia();
        $o = $this->order($cust, $mitra, $l, ['status' => 'selesai']);
        $k = Komplain::create(['order_id' => $o->id, 'customer_id' => $cust->id, 'mitra_id' => $mitra->id, 'jenis' => 'tertukar', 'deskripsi' => 'Baju bukan punya saya', 'lat' => -7.125, 'lng' => 112.725]);

        $this->actingAs($cust)->post("/komplain/{$k->id}/banding", ['alasan' => 'Belum ditolak, tidak boleh banding'])->assertForbidden();
        $this->actingAs($mitra)->post("/komplain/{$k->id}/putuskan", ['keputusan' => 'tolak', 'catatan' => 'Bukan salah kami'])->assertRedirect();
        $this->assertEquals('ditolak', $k->fresh()->status);
        $this->actingAs($admin)->post("/komplain/{$k->id}/putuskan-admin", ['keputusan' => 'setuju'])->assertForbidden(); // belum banding

        $this->actingAs($cust)->post("/komplain/{$k->id}/banding", ['alasan' => 'Foto bukti jelas menunjukkan baju salah'])->assertRedirect();
        $this->assertEquals('banding', $k->fresh()->status);
        $this->actingAs($cust)->post("/komplain/{$k->id}/banding", ['alasan' => 'Mencoba banding untuk kedua kali'])->assertForbidden();
        $this->actingAs($mitra)->post("/komplain/{$k->id}/putuskan", ['keputusan' => 'setuju'])->assertForbidden(); // sudah di tangan admin
        $this->actingAs($admin)->get('/komplain')->assertOk()->assertSee('Banding ke admin')->assertSee('Putuskan');
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $admin->id)->where('judul', 'like', 'Banding komplain%')->exists());

        $this->actingAs($admin)->post("/komplain/{$k->id}/putuskan-admin", ['keputusan' => 'setuju', 'catatan' => 'Bukti valid'])->assertRedirect();
        $k = $k->fresh();
        $this->assertEquals('disetujui', $k->status);
        $this->assertEquals('mitra', $k->penanggung);
        $this->assertEquals('Bukti valid', $k->catatan_admin);
        $this->assertEquals(2, Delivery::where('komplain_id', $k->id)->count());
        $this->actingAs($cust)->get('/komplain')->assertOk()->assertSee('Alasan banding customer');
        $this->actingAs($mitra)->get('/komplain')->assertOk()->assertSee('Catatan admin');
    }

    public function test_banding_ditolak_admin_bersifat_final(): void
    {
        [$admin, $cust, $mitra, , $l] = $this->dunia();
        $o = $this->order($cust, $mitra, $l, ['status' => 'selesai']);
        $k = Komplain::create(['order_id' => $o->id, 'customer_id' => $cust->id, 'mitra_id' => $mitra->id, 'jenis' => 'rusak', 'deskripsi' => 'Kaos luntur setelah dicuci', 'status' => 'banding', 'banding_alasan' => 'Luntur karena salah proses']);
        $this->actingAs($admin)->post("/komplain/{$k->id}/putuskan-admin", ['keputusan' => 'tolak', 'catatan' => 'Tidak ada bukti'])->assertRedirect();
        $this->assertEquals('ditolak', $k->fresh()->status);
        $this->actingAs($cust)->post("/komplain/{$k->id}/banding", ['alasan' => 'Banding lagi untuk kedua kalinya'])->assertForbidden();
        $this->actingAs($admin)->post("/komplain/{$k->id}/putuskan-admin", ['keputusan' => 'setuju'])->assertForbidden();
    }

    public function test_satu_komplain_per_pesanan(): void
    {
        [, $cust, $mitra, , $l] = $this->dunia();
        $o = $this->order($cust, $mitra, $l, ['status' => 'selesai']);
        $this->assertTrue($o->bisaKomplain());
        Komplain::create(['order_id' => $o->id, 'customer_id' => $cust->id, 'mitra_id' => $mitra->id, 'jenis' => 'kurang', 'deskripsi' => 'Satu kaus hilang', 'status' => 'ditolak']);
        $this->assertFalse($o->fresh()->bisaKomplain());
    }

    public function test_customer_bisa_batal_setelah_diterima_selama_belum_dijemput(): void
    {
        [, $cust, $mitra, $kurir, $l] = $this->dunia();
        $o = $this->order($cust, $mitra, $l, ['status' => 'menunggu']);
        $this->actingAs($mitra)->post("/orders/{$o->id}/aksi", ['aksi' => 'terima'])->assertRedirect();
        $this->actingAs($cust)->get("/orders/{$o->id}")->assertOk()->assertSee('Batalkan pesanan');
        $this->actingAs($cust)->post("/orders/{$o->id}/aksi", ['aksi' => 'batal'])->assertRedirect();
        $this->assertEquals('dibatalkan', $o->fresh()->status);
        $this->assertEquals(0, Delivery::where('order_id', $o->id)->count());

        // kurir sudah menjemput: tidak bisa dibatalkan
        $o2 = $this->order($cust, $mitra, $l, ['status' => 'menunggu']);
        $this->actingAs($mitra)->post("/orders/{$o2->id}/aksi", ['aksi' => 'terima'])->assertRedirect();
        $j = Delivery::where('order_id', $o2->id)->firstOrFail();
        $this->actingAs($kurir)->post("/tugas/{$j->id}/ambil")->assertRedirect();
        $this->actingAs($cust)->post("/orders/{$o2->id}/aksi", ['aksi' => 'batal'])->assertForbidden();
        $this->assertEquals('dijemput', $o2->fresh()->status);
    }

    public function test_pesanan_menggantung_dibatalkan_otomatis_setelah_24_jam(): void
    {
        [, $cust, $mitra, , $l] = $this->dunia();
        $lama = $this->order($cust, $mitra, $l, ['status' => 'menunggu']);
        $baru = $this->order($cust, $mitra, $l, ['status' => 'menunggu']);
        $diproses = $this->order($cust, $mitra, $l, ['status' => 'dicuci']);
        DB::table('orders')->whereIn('id', [$lama->id, $diproses->id])->update(['updated_at' => now()->subHours(25)]);
        $this->artisan('pesanan:kadaluarsa')->assertSuccessful();
        $this->assertEquals('dibatalkan', $lama->fresh()->status);
        $this->assertEquals('menunggu', $baru->fresh()->status);
        $this->assertEquals('dicuci', $diproses->fresh()->status);
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $cust->id)->where('judul', 'like', 'Pesanan dibatalkan otomatis%')->exists());
    }

    public function test_akun_yang_dinonaktifkan_langsung_dikeluarkan(): void
    {
        [, $cust] = $this->dunia();
        $this->actingAs($cust)->get('/dashboard')->assertOk();
        $cust->update(['aktif' => false]);
        $this->actingAs($cust->fresh())->get('/dashboard')->assertRedirect('/login');
    }

    public function test_lupa_password_mengirim_tautan_dan_mengganti_password(): void
    {
        Notification::fake();
        [, $cust] = $this->dunia();
        $this->get('/lupa-password')->assertOk();
        $this->post('/lupa-password', ['email' => 'tidak@ada.id'])->assertSessionHas('ok'); // jawaban sama, tidak membocorkan akun
        Notification::assertNothingSent();
        $this->post('/lupa-password', ['email' => $cust->email])->assertSessionHas('ok');
        $token = null;
        Notification::assertSentTo($cust, ResetPassword::class, function ($n) use (&$token) { $token = $n->token; return true; });
        $this->get("/reset-password/{$token}?email={$cust->email}")->assertOk();
        $this->post('/reset-password', ['token' => $token, 'email' => $cust->email, 'password' => 'passwordbaru1', 'password_confirmation' => 'passwordbaru1'])->assertRedirect('/login');
        $this->assertTrue(Hash::check('passwordbaru1', $cust->fresh()->password));
        $this->post('/reset-password', ['token' => $token, 'email' => $cust->email, 'password' => 'passwordlain99', 'password_confirmation' => 'passwordlain99'])->assertSessionHasErrors('email'); // token sekali pakai
    }

    public function test_seeder_demo_mencatat_komisi_dan_pendapatan_mitra(): void
    {
        $this->seed();
        $this->assertGreaterThan(0, Transaksi::where('tipe', 'komisi')->count());
        $this->assertGreaterThan(0, Transaksi::where('tipe', 'pendapatan_mitra')->count());
    }

    public function test_pendapatan_mitra_menampilkan_dana_tertahan_sebelum_pesanan_selesai(): void
    {
        [, $cust, $mitra, , $l] = $this->dunia();
        $o = $this->order($cust, $mitra, $l, ['status' => 'siap', 'metode' => 'antar_sendiri', 'harga_layanan' => 20000]);
        Pembayaran::create(['user_id' => $cust->id, 'order_id' => $o->id, 'tipe' => 'order', 'jumlah' => 20000, 'midtrans_order_id' => 'ORD-tahan', 'status' => 'lunas', 'dibayar_at' => now()]);

        $this->actingAs($mitra)->get('/pendapatan')->assertOk()->assertSee('Menunggu pesanan selesai')->assertSee($o->kode);
        $this->assertEquals(0, Transaksi::where('peran', 'mitra')->count(), 'belum selesai, belum tercatat');

        $o->fresh()->selesaikan();
        $this->actingAs($mitra)->get('/pendapatan')->assertOk()->assertDontSee('Menunggu pesanan selesai')->assertSee('Pendapatan laundry');
        $this->assertEquals(1, Transaksi::where('peran', 'mitra')->where('tipe', 'pendapatan_mitra')->count());
    }
}
