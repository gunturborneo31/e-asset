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
            if (!Schema::hasColumn('barangs', 'merek')) {
                $table->string('merek')->nullable()->after('nama');
            }

            if (!Schema::hasColumn('barangs', 'kondisi')) {
                $table->string('kondisi')->nullable()->after('tipe');
            }

            if (!Schema::hasColumn('barangs', 'spesifikasi')) {
                $table->text('spesifikasi')->nullable()->after('kondisi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $dropColumns = [];

            if (Schema::hasColumn('barangs', 'merek')) {
                $dropColumns[] = 'merek';
            }

            if (Schema::hasColumn('barangs', 'kondisi')) {
                $dropColumns[] = 'kondisi';
            }

            if (Schema::hasColumn('barangs', 'spesifikasi')) {
                $dropColumns[] = 'spesifikasi';
            }

            if (!empty($dropColumns)) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
