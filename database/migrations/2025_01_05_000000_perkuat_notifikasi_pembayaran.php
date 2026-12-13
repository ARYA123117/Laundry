<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
/**
 * Memperkuat tabel notifikasi dan pembayaran:
 *  - isi notifikasi jadi TEXT (sebelumnya 300 karakter; teks lebih panjang membuat notifikasi gagal tersimpan diam-diam)
 *  - indeks untuk polling lonceng (user_id + id) agar tetap cepat saat data banyak
 *  - indeks status pembayaran untuk webhook dan cek status
 */
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('notifikasis')) {
            Schema::table('notifikasis', function (Blueprint $t) {
                $t->text('isi')->nullable()->change();
                $t->string('url', 500)->nullable()->change();
                $t->index(['user_id', 'id'], 'notifikasis_user_id_id_index');
            });
        }
        if (Schema::hasTable('pembayarans')) {
            Schema::table('pembayarans', function (Blueprint $t) {
                $t->index(['user_id', 'tipe', 'status'], 'pembayarans_user_tipe_status_index');
            });
        }
    }
    public function down(): void {
        if (Schema::hasTable('notifikasis')) {
            Schema::table('notifikasis', fn (Blueprint $t) => $t->dropIndex('notifikasis_user_id_id_index'));
        }
        if (Schema::hasTable('pembayarans')) {
            Schema::table('pembayarans', fn (Blueprint $t) => $t->dropIndex('pembayarans_user_tipe_status_index'));
        }
    }
};
