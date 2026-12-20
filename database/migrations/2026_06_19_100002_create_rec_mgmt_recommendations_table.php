<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecMgmtRecommendationsTable extends Migration
{
    public function up()
    {
        Schema::create('rec_mgmt_recommendations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('indicator_mgmt_id');
            $table->enum('urgency_level', ['TINGGI', 'SEDANG', 'RENDAH']);
            $table->unsignedTinyInteger('rec_rank');
            $table->unsignedBigInteger('kb_strategy_id')->nullable();
            $table->decimal('cosine_score', 6, 4);
            $table->unsignedTinyInteger('skor_trigger');
            $table->text('recommendation_text_short');
            $table->text('recommendation_text_full');
            $table->unsignedBigInteger('version_id');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->index(['indicator_mgmt_id', 'urgency_level'], 'idx_indicator_urgency');
            $table->index('version_id', 'idx_version');
            $table->index('kb_strategy_id', 'idx_kb_strategy');
            $table->unique(
                ['indicator_mgmt_id', 'urgency_level', 'rec_rank', 'skor_trigger', 'version_id'],
                'uq_mgmt_ind_urg_rank_skor_ver'
            );

            $table->foreign('indicator_mgmt_id', 'fk_mgmt_rec_indicator')
                ->references('id')->on('indicator_managements')
                ->onDelete('cascade');
            $table->foreign('kb_strategy_id', 'fk_mgmt_rec_strategy')
                ->references('id')->on('rec_mgmt_kb_strategies')
                ->onDelete('set null');
            $table->foreign('version_id', 'fk_mgmt_rec_version')
                ->references('id')->on('rec_model_versions')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_mgmt_recommendations');
    }
}
