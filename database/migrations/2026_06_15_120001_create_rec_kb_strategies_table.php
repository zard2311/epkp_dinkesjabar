<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecKbStrategiesTable extends Migration
{
    /**
     * Master pool strategi KB — no FK dependencies.
     */
    public function up()
    {
        Schema::create('rec_kb_strategies', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->unsignedInteger('kb_row_id')->comment('Row index di kb_master_corpus.xlsx');
            $table->string('strategy_hash', 64)->nullable()->comment('SHA256 untuk future migration (strategy_name+subdomain+family_name)');
            $table->text('strategy_name');
            $table->string('family_name', 255);
            $table->string('domain', 100);
            $table->string('subdomain', 100);
            $table->unsignedTinyInteger('cluster')->comment('2-5 only (cluster 1 has no KB)');
            $table->text('care_trigger')->nullable();
            $table->text('operational_flow')->nullable();
            $table->text('source')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->index('subdomain', 'idx_subdomain');
            $table->index('cluster', 'idx_cluster');
            $table->index('family_name', 'idx_family');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_kb_strategies');
    }
}
