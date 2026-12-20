<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Memastikan kolom teks "Lainnya" untuk sumber air & listrik utama ada
 * (aman jika migrasi 2026_04_16 / 2026_04_17 belum pernah jalan di DB tertentu).
 */
class EnsurePerizinanInstrument3LainnyaColumns extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('perizinan_instrument3s')) {
            return;
        }

        if (!Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_air_lainnya')) {
            Schema::table('perizinan_instrument3s', function (Blueprint $table) {
                $table->string('prasarana_sumber_air_lainnya', 500)->nullable();
            });
        }

        if (!Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_listrik_utama_lainnya')) {
            Schema::table('perizinan_instrument3s', function (Blueprint $table) {
                $table->string('prasarana_sumber_listrik_utama_lainnya', 500)->nullable();
            });
        }
    }

    public function down()
    {
        // Tidak di-drop: kolom bisa juga dibuat migrasi 2026_04_16 / 2026_04_17.
    }
}
