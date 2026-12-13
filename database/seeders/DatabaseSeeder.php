<?php
namespace Database\Seeders;
use App\Models\{User, Layanan, Order, Delivery, Transaksi, Setting};
use App\Support\Biaya;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach (Setting::DEF as $k => $v) Setting::create(['key' => $k, 'value' => (string) $v]);
        // Production: hanya pengaturan dan satu admin dari .env. Tanpa akun demo berpassword 'password'.
        if (app()->isProduction()) {
            $pw = env('ADMIN_PASSWORD'); if (!$pw || strlen($pw) < 10) throw new \RuntimeException('Isi ADMIN_PASSWORD (min 10 karakter) di .env sebelum seed.');
            User::create(['name' => 'Admin CleanCampus', 'email' => env('ADMIN_EMAIL', 'admin@example.com'), 'password' => $pw, 'role' => 'admin']);
            return;
        }
        $p = 'password';
        User::create(['name' => 'Admin CleanCampus', 'email' => 'admin@laundry.test', 'password' => $p, 'role' => 'admin']);
        $c1 = User::create(['name' => 'Budi Mahasiswa', 'email' => 'customer@laundry.test', 'password' => $p, 'role' => 'customer', 'phone' => '081211110001', 'alamat' => 'Kos Melati No. 5, dekat kampus', 'lat' => -7.1210, 'lng' => 112.7260]);
        User::create(['name' => 'Sinta Premium', 'email' => 'premium@laundry.test', 'password' => $p, 'role' => 'customer', 'phone' => '081211110002', 'alamat' => 'Kos Anggrek No. 2', 'premium_until' => today()->addDays(20)]);
        $tokos = [
            ['Laundry Bersih Kampus', 'mitra@laundry.test', 'Jl. Kampus No. 10', -7.1245, 112.7230, [['Cuci Kering', 6000], ['Cuci Basah', 4500], ['Cuci + Setrika', 8000], ['Express 6 Jam', 12000]]],
            ['Wangi Express', 'wangi@laundry.test', 'Jl. Mawar No. 3', -7.1180, 112.7300, [['Cuci Kering', 5500], ['Cuci + Setrika', 7500], ['Express 6 Jam', 11000]]],
            ['Kilat Kos Laundry', 'kilat@laundry.test', 'Jl. Melati No. 21', -7.1300, 112.7150, [['Cuci Kering', 7000], ['Cuci Basah', 5000], ['Cuci + Setrika', 9000]]],
        ];
        foreach ($tokos as [$nama, $email, $alamat, $lat, $lng, $ls]) {
            $m = User::create(['name' => $nama, 'email' => $email, 'password' => $p, 'role' => 'mitra', 'phone' => '0822'.rand(1000000, 9999999), 'alamat' => $alamat]);
            $m->profile()->create(['nama_toko' => $nama, 'alamat' => $alamat, 'lat' => $lat, 'lng' => $lng]);
            foreach ($ls as [$n, $h]) Layanan::create(['mitra_id' => $m->id, 'nama' => $n, 'harga_per_kg' => $h]);
        }
        User::create(['name' => 'Rian Kurir', 'email' => 'kurir@laundry.test', 'password' => $p, 'role' => 'kurir', 'phone' => '083311110001']);
        User::create(['name' => 'Dimas Kurir', 'email' => 'kurir2@laundry.test', 'password' => $p, 'role' => 'kurir', 'phone' => '083311110002']);

        // Riwayat contoh supaya dashboard tidak kosong
        $mitras = User::where('role', 'mitra')->with('layanans', 'profile')->get(); $kurirs = User::where('role', 'kurir')->get();
        foreach ([1, 1, 2, 3, 3, 4, 5, 6, 7, 9, 10, 12] as $i => $d) {
            $m = $mitras[$i % 3]; $l = $m->layanans[$i % $m->layanans->count()]; $aj = $i % 2 === 0; $kg = [3, 4.5, 2, 5, 6, 3.5][$i % 6];
            $t = now()->subDays($d)->setTime(9 + $i % 8, 15);
            $leg = $aj ? Biaya::leg(Biaya::km(-7.1210, 112.7260, $m->profile->lat, $m->profile->lng)) : 0; $harga = (int) round($kg * $l->harga_per_kg);
            $o = Order::create(['kode' => 'CC-'.strtoupper(Str::random(6)), 'customer_id' => $c1->id, 'mitra_id' => $m->id, 'layanan_id' => $l->id, 'nama_pemesan' => $c1->name, 'telepon' => $c1->phone,
                'metode' => $aj ? 'antar_jemput' : 'antar_sendiri', 'alamat' => $c1->alamat, 'lat' => -7.1210, 'lng' => 112.7260, 'tarif_kg' => $l->harga_per_kg, 'berat_estimasi' => $kg, 'berat_final' => $kg,
                'harga_layanan' => $harga, 'ongkir' => 2 * $leg, 'ongkir_leg' => $leg, 'total' => $harga + 2 * $leg, 'status' => 'dicuci', 'created_at' => $t, 'updated_at' => $t]);
            $o->selesaikan(); // mengubah status jadi selesai + mencatat komisi dan pendapatan mitra
            if ($aj) foreach (['jemput', 'antar'] as $tp) {
                $k = $kurirs[$i % 2];
                Delivery::create(['order_id' => $o->id, 'tipe' => $tp, 'kurir_id' => $k->id, 'status' => 'selesai', 'fee' => $leg, 'diambil_at' => $t, 'selesai_at' => $t, 'created_at' => $t, 'updated_at' => $t]);
                Transaksi::create(['peran' => 'kurir', 'user_id' => $k->id, 'order_id' => $o->id, 'tipe' => 'ongkir', 'jumlah' => $leg, 'keterangan' => ucfirst($tp)." {$o->kode}"]);
            }
            Transaksi::where('order_id', $o->id)->update(['created_at' => $t, 'updated_at' => $t]);
        }
        foreach (['menunggu' => 'antar_jemput', 'dicuci' => 'antar_sendiri'] as $st => $mt) {
            $m = $mitras[0]; $l = $m->layanans[0]; $h = (int) round(3 * $l->harga_per_kg); $leg = $mt === 'antar_jemput' ? Biaya::leg(Biaya::km(-7.1210, 112.7260, $m->profile->lat, $m->profile->lng)) : 0;
            Order::create(['kode' => 'CC-'.strtoupper(Str::random(6)), 'customer_id' => $c1->id, 'mitra_id' => $m->id, 'layanan_id' => $l->id, 'nama_pemesan' => $c1->name, 'telepon' => $c1->phone, 'metode' => $mt,
                'alamat' => $c1->alamat, 'lat' => -7.1210, 'lng' => 112.7260, 'tarif_kg' => $l->harga_per_kg, 'berat_estimasi' => 3, 'berat_final' => $st === 'dicuci' ? 3 : null, 'harga_layanan' => $h, 'ongkir' => 2 * $leg, 'ongkir_leg' => $leg, 'total' => $h + 2 * $leg, 'status' => $st]);
        }
    }
}
