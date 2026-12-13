<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('notifikasis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('judul');
            $t->string('isi', 300)->nullable();
            $t->string('url')->nullable();
            $t->timestamp('dibaca_at')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'dibaca_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('notifikasis'); }
};
