<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class EnhanceRecommendationLogsTable extends Migration
{
    /**
     * Menambahkan kolom Hidden Metadata Governance (PRD Section 8.4)
     * ke tabel recommendation_logs yang sudah ada.
     */
    public function up()
    {
        Schema::table('recommendation_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('recommendation_logs', 'performance_id')) {
                $table->unsignedBigInteger('performance_id')
                    ->nullable()
                    ->after('i_id')
                    ->comment('FK ke performances.id atau managements.id');
            }

            if (!Schema::hasColumn('recommendation_logs', 'selected_rank')) {
                $table->tinyInteger('selected_rank')
                    ->nullable()
                    ->after('similarity_score')
                    ->comment('Posisi kartu yang dipilih verifikator (1, 2, atau 3)');
            }

            if (!Schema::hasColumn('recommendation_logs', 'recommendation_source')) {
                $table->string('recommendation_source', 50)
                    ->nullable()
                    ->after('source_label')
                    ->comment('Sumber: retrieval_kb, template, manual');
            }

            if (!Schema::hasColumn('recommendation_logs', 'template_type')) {
                $table->string('template_type', 50)
                    ->nullable()
                    ->after('recommendation_source')
                    ->comment('Jenis template jika dari cold start');
            }

            if (!Schema::hasColumn('recommendation_logs', 'edited_from_ai')) {
                $table->boolean('edited_from_ai')
                    ->default(false)
                    ->after('was_edited')
                    ->comment('True jika teks diedit dari saran AI sebelum disimpan');
            }

            if (!Schema::hasColumn('recommendation_logs', 'quality_score')) {
                $table->float('quality_score')
                    ->nullable()
                    ->after('edited_from_ai')
                    ->comment('Skor kualitas teks rekomendasi (0-5)');
            }

            if (!Schema::hasColumn('recommendation_logs', 'final_recommendation')) {
                $table->text('final_recommendation')
                    ->nullable()
                    ->after('quality_score')
                    ->comment('Teks final yang disimpan verifikator');
            }
        });
    }

    public function down()
    {
        Schema::table('recommendation_logs', function (Blueprint $table) {
            $columns = [
                'performance_id',
                'selected_rank',
                'recommendation_source',
                'template_type',
                'edited_from_ai',
                'quality_score',
                'final_recommendation',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('recommendation_logs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
