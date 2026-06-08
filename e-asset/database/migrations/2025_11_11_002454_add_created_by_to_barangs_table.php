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
        Schema::table('barangs', function (Blueprint $table) {
            // Gunakan char(36) secara eksplisit agar cocok dengan tabel users dari SQL lama
            // Kita tambahkan index() agar performa query lebih cepat
            $table->char('created_by', 36)->collation('utf8mb4_unicode_ci')->nullable()->index()->after('kode_asset_id');

            // Tambahkan foreign key constraint secara terpisah
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null'); // Jika user dihapus, data barang tetap ada tapi created_by jadi NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            // Drop foreign key dulu menggunakan array syntax [nama_kolom]
            $table->dropForeign(['created_by']);
            // Baru drop kolomnya
            $table->dropColumn('created_by');
        });
    }
};
