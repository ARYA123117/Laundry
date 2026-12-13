<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    // Komplain sekarang diputuskan oleh mitra, bukan admin.
    public function up(): void {
        Schema::table('komplains', fn (Blueprint $t) => $t->renameColumn('catatan_admin', 'catatan_mitra'));
    }
    public function down(): void {
        Schema::table('komplains', fn (Blueprint $t) => $t->renameColumn('catatan_mitra', 'catatan_admin'));
    }
};
