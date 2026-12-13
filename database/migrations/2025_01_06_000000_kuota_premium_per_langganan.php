<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
/** Jatah antar jemput gratis dicatat per langganan: tiap pembelian atau perpanjangan menambah jatah, tidak lagi reset tiap bulan. */
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users', 'premium_kuota_total')) $t->unsignedInteger('premium_kuota_total')->default(0);
            if (!Schema::hasColumn('users', 'premium_kuota_mulai')) $t->timestamp('premium_kuota_mulai')->nullable();
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $t) { $t->dropColumn(['premium_kuota_total', 'premium_kuota_mulai']); });
    }
};
