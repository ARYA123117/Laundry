<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
return new class extends Migration {
    public function up(): void {
        Schema::create('pembayarans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->string('tipe');                       // order | premium
            $t->string('midtrans_order_id')->unique();
            $t->unsignedBigInteger('jumlah');
            $t->string('status')->default('pending'); // pending | lunas | gagal | kadaluarsa
            $t->string('snap_token')->nullable();
            $t->string('metode')->nullable();
            $t->timestamp('dibayar_at')->nullable();
            $t->timestamps();
            $t->index(['order_id', 'status']);
        });
        Schema::table('komplains', function (Blueprint $t) {
            $t->text('banding_alasan')->nullable();
            $t->string('catatan_admin', 300)->nullable();
        });
        // Premium lama (Rp 49.000 untuk 6 pesanan) merugikan admin; ganti hanya bila admin belum mengubahnya sendiri.
        DB::table('settings')->where('key', 'premium_harga')->where('value', '49000')->update(['value' => '79000']);
        DB::table('settings')->where('key', 'premium_kuota')->where('value', '6')->update(['value' => '4']);
    }
    public function down(): void {
        Schema::table('komplains', fn (Blueprint $t) => $t->dropColumn(['banding_alasan', 'catatan_admin']));
        Schema::dropIfExists('pembayarans');
    }
};
