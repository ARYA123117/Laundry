<?php

namespace Tests\Feature;

use App\Models\{Delivery, Komplain, Layanan, Order, Setting, Transaksi, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\FakeMidtrans;
use Tests\TestCase;

class AdminAndKurirTest extends TestCase
{
    use RefreshDatabase, FakeMidtrans;

    public function test_admin_dashboard_works_with_empty_and_negative_profit_data(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role' => 'admin',
            'aktif' => true,
        ]);

        // Empty state
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Pendapatan bersih admin');

        // Negative daily net profit (subsidi > komisi)
        Transaksi::create([
            'peran' => 'admin',
            'tipe' => 'subsidi',
            'jumlah' => -25000,
            'keterangan' => 'Subsidi tes',
        ]);

        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/pendapatan')->assertOk();
        $this->actingAs($admin)->get('/pengaturan')->assertOk();
        $this->actingAs($admin)->get('/pengguna')->assertOk();
        $this->actingAs($admin)->get('/orders')->assertOk();
        $this->actingAs($admin)->get('/komplain')->assertOk();
    }

    public function test_admin_user_management_and_edit_form_hides_toko_for_non_mitra(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role' => 'admin',
            'aktif' => true,
        ]);
        $kurir = User::create([
            'name' => 'Kurir Test',
            'email' => 'kurir@test.local',
            'password' => 'password',
            'role' => 'kurir',
            'aktif' => false,
        ]);
        $mitra = User::create([
            'name' => 'Mitra Test',
            'email' => 'mitra@test.local',
            'password' => 'password',
            'role' => 'mitra',
            'aktif' => true,
        ]);

        $this->actingAs($admin)->get("/pengguna/{$kurir->id}/edit")
            ->assertOk()
            ->assertSee('isMitra=false', false);

        $this->actingAs($admin)->post("/pengguna/{$kurir->id}/aktif")->assertRedirect();
        $this->assertTrue($kurir->fresh()->aktif);

        // Blokir mitra even if profile wasn't created yet
        $this->actingAs($admin)->post("/pengguna/{$mitra->id}/blokir")->assertRedirect();
        $this->assertTrue($mitra->fresh()->profile->diblokir);
    }

    public function test_kurir_dashboard_tugas_and_full_delivery_plus_komplain_flow(): void
    {
        Storage::fake('public');
        foreach (Setting::DEF as $k => $v) {
            Setting::create(['key' => $k, 'value' => (string) $v]);
        }

        $admin = User::create(['name' => 'Admin', 'email' => 'a@t.id', 'password' => 'password', 'role' => 'admin']);
        $cust = User::create(['name' => 'Budi', 'email' => 'c@t.id', 'password' => 'password', 'role' => 'customer', 'phone' => '0811']);
        $mitra = User::create(['name' => 'Mitra', 'email' => 'm@t.id', 'password' => 'password', 'role' => 'mitra', 'phone' => '0822']);
        $mitra->profile()->create(['nama_toko' => 'Toko Bersih', 'alamat' => 'Jl. Kampus 1', 'lat' => -7.12, 'lng' => 112.72]);
        $layanan = Layanan::create(['mitra_id' => $mitra->id, 'nama' => 'Cuci Kering', 'harga_per_kg' => 6000]);
        $kurir = User::create(['name' => 'Rian', 'email' => 'k@t.id', 'password' => 'password', 'role' => 'kurir', 'phone' => '0833']);

        $order = Order::create([
            'kode' => 'CC-TEST01',
            'customer_id' => $cust->id,
            'mitra_id' => $mitra->id,
            'layanan_id' => $layanan->id,
            'nama_pemesan' => 'Budi',
            'telepon' => '0811',
            'metode' => 'antar_jemput',
            'alamat' => 'Kos Melati',
            'lat' => -7.125,
            'lng' => 112.725,
            'jarak_km' => 0.8,
            'tarif_kg' => 6000,
            'berat_estimasi' => 3,
            'harga_layanan' => 18000,
            'ongkir' => 10000,
            'ongkir_leg' => 5000,
            'total' => 28000,
            'catatan' => 'Pagar biru',
            'status' => 'menunggu',
        ]);

        // Mitra accepts -> creates jemput delivery
        $this->actingAs($mitra)->post("/orders/{$order->id}/aksi", ['aksi' => 'terima'])->assertRedirect();
        $pickup = Delivery::where('order_id', $order->id)->where('tipe', 'jemput')->firstOrFail();

        // Kurir dashboard and tugas render without Blade ParseError
        $this->actingAs($kurir)->get('/dashboard')->assertOk()->assertSee('CC-TEST01')->assertSee('Catatan: Pagar biru');
        $this->actingAs($kurir)->get('/tugas')->assertOk()->assertSee('CC-TEST01');
        $this->actingAs($kurir)->getJson('/tugas/count')->assertOk()->assertJson(['n' => 1]);

        // Kurir takes pickup job
        $this->actingAs($kurir)->post("/tugas/{$pickup->id}/ambil")->assertRedirect();
        $this->assertEquals('diambil', $pickup->fresh()->status);
        $this->assertEquals('dijemput', $order->fresh()->status);
        $this->actingAs($kurir)->get('/dashboard')->assertOk()->assertSee('Tugas aktif');
        $this->actingAs($kurir)->getJson('/tugas/count')->assertOk()->assertJson(['n' => 0]);

        // Kurir finishes pickup
        $this->actingAs($kurir)->post("/tugas/{$pickup->id}/selesai")->assertRedirect();
        $this->assertEquals('selesai', $pickup->fresh()->status);

        // Mitra washes & marks ready -> creates antar delivery
        $this->actingAs($mitra)->post("/orders/{$order->id}/aksi", ['aksi' => 'cuci', 'berat' => 3])->assertRedirect();
        $this->actingAs($mitra)->post("/orders/{$order->id}/aksi", ['aksi' => 'siap'])->assertRedirect();
        $dropoff = Delivery::where('order_id', $order->id)->where('tipe', 'antar')->firstOrFail();

        // Tugas antar tertahan sampai customer membayar lewat Midtrans (Sandbox)
        $this->fakeMidtrans();
        $this->assertEquals('tertunda', $dropoff->status);
        $this->actingAs($kurir)->post("/tugas/{$dropoff->id}/ambil")->assertSessionHasErrors('ambil');
        $this->actingAs($cust)->postJson("/orders/{$order->id}/bayar")->assertOk()->assertJson(['token' => 'tok-abc']);
        $this->kirimWebhook(\App\Models\Pembayaran::where('order_id', $order->id)->firstOrFail())->assertOk();
        $this->assertEquals('tersedia', $dropoff->fresh()->status);

        // Kurir takes and finishes dropoff with proof photo
        $this->actingAs($kurir)->post("/tugas/{$dropoff->id}/ambil")->assertRedirect();
        $this->actingAs($kurir)->post("/tugas/{$dropoff->id}/selesai", [
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $this->assertEquals('selesai', $order->fresh()->status);
        // Mitra bisa melihat foto bukti cucian sudah sampai ke customer
        $this->actingAs($mitra)->get("/orders/{$order->id}")->assertOk()->assertSee('Cucian sudah sampai ke customer');
        $this->actingAs($kurir)->get('/pendapatan')->assertOk()->assertSee('CC-TEST01');

        // Customer files komplain, admin approves -> creates tukar_ambil & tukar_antar
        $this->actingAs($cust)->post("/orders/{$order->id}/komplain", [
            'jenis' => 'tertukar',
            'deskripsi' => 'Baju saya tertukar dengan milik orang lain',
            'foto' => UploadedFile::fake()->image('komplain.jpg'),
            'alamat' => 'Kos Melati',
            'lat' => -7.125,
            'lng' => 112.725,
        ])->assertRedirect('/komplain');

        $komplain = Komplain::firstOrFail();
        // Admin tidak ikut memutuskan, hanya bisa melihat riwayat
        $this->actingAs($admin)->get('/komplain')->assertOk();
        $this->actingAs($admin)->post("/komplain/{$komplain->id}/putuskan", ['keputusan' => 'setuju'])->assertForbidden();
        $this->actingAs($admin)->post("/komplain/{$komplain->id}/putuskan-admin", ['keputusan' => 'setuju'])->assertForbidden(); // belum ada banding
        $this->assertEquals('diajukan', $komplain->fresh()->status);
        $this->actingAs($mitra)->post("/komplain/{$komplain->id}/putuskan", ['keputusan' => 'setuju', 'catatan' => 'Segera tukar'])->assertRedirect();
        $this->assertEquals('disetujui', $komplain->fresh()->status);
        $this->assertEquals('mitra', $komplain->fresh()->penanggung);

        $this->actingAs($kurir)->get('/dashboard')->assertOk()->assertSee('Komplain: ambil barang yang salah');
        $this->actingAs($kurir)->get('/tugas')->assertOk()->assertSee('Komplain: ambil barang yang salah');

        // Kurir ambil barang -> mitra siapkan -> kurir antar; ongkos dua perjalanan dipotong dari mitra
        $ambil = Delivery::where('komplain_id', $komplain->id)->where('tipe', 'tukar_ambil')->firstOrFail();
        $this->actingAs($kurir)->post("/tugas/{$ambil->id}/ambil")->assertRedirect();
        $this->actingAs($kurir)->post("/tugas/{$ambil->id}/selesai")->assertRedirect();
        $this->actingAs($mitra)->post("/komplain/{$komplain->id}/siap")->assertRedirect();
        $tukarAntar = Delivery::where('komplain_id', $komplain->id)->where('tipe', 'tukar_antar')->firstOrFail();
        $this->actingAs($kurir)->post("/tugas/{$tukarAntar->id}/ambil")->assertRedirect();
        $this->actingAs($kurir)->post("/tugas/{$tukarAntar->id}/selesai", ['bukti' => UploadedFile::fake()->image('tukar.jpg')])->assertRedirect();
        $this->assertEquals('selesai', $komplain->fresh()->status);
        $this->assertEquals(-10000, (int) Transaksi::where('peran', 'mitra')->where('tipe', 'potongan_komplain')->sum('jumlah'));
        $this->assertEquals(0, Transaksi::where('peran', 'admin')->where('tipe', 'subsidi_komplain')->count());

        // Notifikasi sampai ke pihak yang tepat
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $mitra->id)->where('judul', 'like', 'Komplain baru%')->exists());
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $mitra->id)->where('judul', 'Cucian sudah sampai ke customer')->exists());
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $cust->id)->where('judul', 'Komplain disetujui')->exists());
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $kurir->id)->where('judul', 'Tugas komplain baru')->exists());
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $admin->id)->where('judul', 'like', 'Komplain baru%')->exists());
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $kurir->id)->where('judul', 'like', 'Tugas selesai%')->exists());
        $this->actingAs($mitra)->get('/dashboard')->assertOk()->assertSee('Bukti cucian sampai ke customer')->assertSee('CC-TEST01');
        $this->actingAs($mitra)->get('/notifikasi')->assertOk()->assertSee('Komplain baru');
        $this->actingAs($mitra)->getJson('/notifikasi/count')->assertOk()->assertJsonStructure(['n', 'max', 'baru']);
        $nid = \App\Models\Notifikasi::where('user_id', $mitra->id)->firstOrFail();
        $this->actingAs($cust)->get("/notifikasi/{$nid->id}")->assertForbidden();
        $this->actingAs($mitra)->get("/notifikasi/{$nid->id}")->assertRedirect();

        // Admin cannot delete user who has komplain / orders
        $this->actingAs($admin)->delete("/pengguna/{$cust->id}")->assertSessionHasErrors('hapus');
    }
}
