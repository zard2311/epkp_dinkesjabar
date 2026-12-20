<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menambahkan kolom numerator_input ke tabel performances.
     *
     * - numerator_input: nilai mentah yang diinput puskesmas per-TW (TIDAK pernah dikumulatifkan).
     * - numerator: nilai untuk kalkulasi (kumulatif atau per-TW sesuai setting indikator).
     *
     * Backfill otomatis:
     * - Non-kumulatif / TW1: numerator_input = numerator (sama persis).
     * - Kumulatif TW>1: numerator_input = numerator - numerator_TW_sebelumnya (penambahan murni).
     */
    public function up(): void
    {
        if (!Schema::hasColumn('performances', 'numerator_input')) {
            Schema::table('performances', function (Blueprint $table) {
                $table->float('numerator_input')->nullable()->after('numerator')
                    ->comment('Nilai numerator murni per-TW yang diinput user (sebelum dikumulatifkan)');
            });
        }

        // 1. Backfill cepat: isi numerator_input = numerator untuk semua data yang masih null
        DB::statement("UPDATE performances SET numerator_input = numerator WHERE numerator_input IS NULL");

        // 2. Untuk indikator yang berstatus kumulatif, sinkronkan nilai kumulatifnya menggunakan service
        $cumulativeIndicators = DB::table('indicators')->where('is_cumulative_numerator', 1)->pluck('id');
        if ($cumulativeIndicators->isNotEmpty()) {
            $service = new \App\Services\NumeratorRecalculationService();
            foreach ($cumulativeIndicators as $indId) {
                $service->recalculateForIndicator((int)$indId, 1);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('performances', function (Blueprint $table) {
            $table->dropColumn('numerator_input');
        });
    }
};

