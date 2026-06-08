<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peminjaman_logs', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel peminjaman_assets
            $table->foreignUuid('peminjaman_asset_id')->constrained('peminjaman_assets')->cascadeOnDelete();
            // Relasi ke user (siapa yang melakukan aksi)
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->string('action'); // 'DISPOSISI', 'UPLOAD', 'SETUJU', 'TOLAK', 'TARIK'
            $table->text('notes')->nullable(); // Untuk menyimpan pesan/catatan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_logs');
    }
};
