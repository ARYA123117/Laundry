<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('customer'); // admin|customer|mitra|kurir
            $t->string('phone')->nullable();
            $t->text('alamat')->nullable();
            $t->boolean('aktif')->default(true);
            $t->date('premium_until')->nullable();
            $t->double('lat')->nullable(); $t->double('lng')->nullable(); // lokasi terakhir customer
        });
        Schema::create('mitra_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('nama_toko'); $t->string('foto')->nullable(); $t->text('alamat')->nullable();
            $t->double('lat')->nullable(); $t->double('lng')->nullable();
            $t->boolean('buka')->default(true);      // dikontrol mitra (libur / buka)
            $t->boolean('diblokir')->default(false); // dikontrol admin (nonaktif sementara)
            $t->timestamps();
        });
        Schema::create('layanans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mitra_id')->constrained('users')->cascadeOnDelete();
            $t->string('nama'); $t->unsignedInteger('harga_per_kg');
            $t->timestamps();
        });
        Schema::create('settings', function (Blueprint $t) { $t->string('key')->primary(); $t->string('value'); });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->foreignId('customer_id')->constrained('users');
            $t->foreignId('mitra_id')->constrained('users');
            $t->foreignId('layanan_id')->constrained('layanans');
            $t->string('nama_pemesan'); $t->string('telepon');
            $t->string('metode')->default('antar_sendiri'); // antar_sendiri|antar_jemput
            $t->text('alamat')->nullable(); $t->double('lat')->nullable(); $t->double('lng')->nullable();
            $t->decimal('jarak_km', 6, 2)->default(0);
            $t->unsignedInteger('tarif_kg');
            $t->decimal('berat_estimasi', 6, 1); $t->decimal('berat_final', 6, 1)->nullable();
            $t->unsignedInteger('harga_layanan')->default(0);
            $t->unsignedInteger('ongkir')->default(0);      // yang dibayar customer
            $t->unsignedInteger('ongkir_leg')->default(0);  // ongkos kurir per perjalanan
            $t->boolean('gratis_ongkir')->default(false);   // memakai kuota premium
            $t->unsignedInteger('total')->default(0);
            $t->unsignedInteger('komisi')->default(0);
            $t->string('catatan')->nullable();
            $t->string('status')->default('menunggu');
            $t->timestamps();
        });
        Schema::create('komplains', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('customer_id')->constrained('users');
            $t->foreignId('mitra_id')->constrained('users');
            $t->string('jenis'); $t->text('deskripsi'); $t->string('foto')->nullable();
            $t->text('alamat')->nullable(); $t->double('lat')->nullable(); $t->double('lng')->nullable();
            $t->string('status')->default('diajukan'); // diajukan|disetujui|ditolak|selesai
            $t->string('penanggung')->nullable();      // mitra|admin: siapa menanggung ongkos kurir
            $t->text('catatan_admin')->nullable();
            $t->timestamps();
        });
        Schema::create('deliveries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('tipe'); // jemput|antar|tukar_ambil|tukar_antar
            $t->foreignId('komplain_id')->nullable()->constrained('komplains')->nullOnDelete();
            $t->foreignId('kurir_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('status')->default('tersedia'); // tertunda|tersedia|diambil|selesai
            $t->unsignedInteger('fee')->default(0);
            $t->string('bukti')->nullable();
            $t->timestamp('diambil_at')->nullable(); $t->timestamp('selesai_at')->nullable();
            $t->timestamps();
        });
        Schema::create('transaksis', function (Blueprint $t) {
            $t->id();
            $t->string('peran'); // admin|mitra|kurir
            $t->unsignedBigInteger('user_id')->nullable();
            $t->unsignedBigInteger('order_id')->nullable();
            $t->string('tipe'); $t->integer('jumlah'); $t->string('keterangan');
            $t->timestamps();
            $t->index(['peran', 'user_id']);
        });
    }
    public function down(): void {
        foreach (['transaksis','deliveries','komplains','orders','settings','layanans','mitra_profiles'] as $n) Schema::dropIfExists($n);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role','phone','alamat','aktif','premium_until','lat','lng']));
    }
};
