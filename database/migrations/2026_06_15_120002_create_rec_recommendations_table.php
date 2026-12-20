<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecRecommendationsTable extends Migration
{
    /**
     * Narasi per indikator-urgency-rank.
     * FK → indicators, rec_kb_strategies, rec_meta_version.
     */
    public function up()
    {
        Schema::create('rec_recommendations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('indicator_id');
            $table->enum('urgency_level', ['TINGGI', 'SEDANG', 'RENDAH']);
            $table->unsignedTinyInteger('rec_rank')->comment('1-5');
            $table->unsignedBigInteger('kb_strategy_id')->nullable();
            $table->decimal('family_score', 6, 4);
            $table->boolean('passed_threshold')->default(false);
            $table->text('recommendation_text_short');
            $table->text('recommendation_text_full');
            $table->unsignedBigInteger('version_id');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->unique(
                ['indicator_id', 'urgency_level', 'rec_rank', 'version_id'],
                'uq_ind_urg_rank_ver'
            );
            $table->index('indicator_id', 'idx_indicator');
            $table->index('urgency_level', 'idx_urgency');
            $table->index('version_id', 'idx_version');
            $table->index(['indicator_id', 'urgency_level'], 'idx_runtime_indicator_urgency');

            $table->foreign('indicator_id', 'fk_rec_indicator')
                ->references('id')->on('indicators')
                ->onDelete('cascade');
            $table->foreign('kb_strategy_id', 'fk_rec_strategy')
                ->references('id')->on('rec_kb_strategies')
                ->onDelete('set null');
            $table->foreign('version_id', 'fk_rec_version')
                ->references('id')->on('rec_meta_version')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_recommendations');
    }
}
