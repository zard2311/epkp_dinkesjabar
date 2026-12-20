<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

/**
 * Hapus tabel legacy PRD v5.2 (TF-IDF / rule-based runtime).
 *
 * Digantikan oleh skema Path C: rec_recommendations + rec_verifier_log.
 *
 * Aman dijalankan jika tabel sudah di-drop manual (dropIfExists).
 * Rollback tidak mengembalikan tabel — data & skema legacy tidak di-restore.
 */
class DropLegacyPrdV52RecommendationTables extends Migration
{
    public function up()
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('recommendation_logs');
        Schema::dropIfExists('recommendation_templates');
        Schema::dropIfExists('retrieval_kb');

        Schema::enableForeignKeyConstraints();
    }

    public function down()
    {
        // Irreversible: tabel PRD v5.2 tidak di-restore otomatis.
    }
}
