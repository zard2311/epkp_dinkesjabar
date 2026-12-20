<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecommendationLogsTable extends Migration
{
    public function up()
    {
        Schema::create('recommendation_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('a_id');
            $table->unsignedBigInteger('sa_id');
            $table->unsignedBigInteger('i_id');
            $table->integer('cluster_id');
            // 'tfidf' | 'rule' | 'fallback_sc' | 'template'
            $table->string('engine_used', 20);
            // NULL jika rule-based atau template
            $table->float('similarity_score')->nullable();
            // 'Histori Sistem' | 'Rekomendasi Kategori' | 'Template Standar'
            $table->string('source_label', 50);
            // 0 = disimpan as-is, 1 = diedit verifikator sebelum disimpan
            $table->tinyInteger('was_edited')->default(0);
            $table->timestamp('saved_at');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('a_id')->references('id')->on('assessments');
            $table->foreign('sa_id')->references('id')->on('sub_assessments');
            $table->foreign('user_id')->references('id')->on('users');

            $table->index(['i_id', 'cluster_id', 'saved_at'], 'idx_log_i_cluster_saved');
        });
    }

    public function down()
    {
        Schema::dropIfExists('recommendation_logs');
    }
}
