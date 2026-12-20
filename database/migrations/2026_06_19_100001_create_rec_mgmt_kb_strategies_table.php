<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecMgmtKbStrategiesTable extends Migration
{
    public function up()
    {
        Schema::create('rec_mgmt_kb_strategies', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->unsignedInteger('kb_row_id');
            $table->unsignedBigInteger('indicator_mgmt_id');
            $table->unsignedTinyInteger('scenario_num');
            $table->text('root_cause_label');
            $table->text('strategy_name');
            $table->string('domain', 200);
            $table->string('subdomain', 200);
            $table->string('intervention_family', 200);
            $table->text('care_trigger')->nullable();
            $table->text('operational_flow')->nullable();
            $table->unsignedTinyInteger('cluster')->default(1);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->index('indicator_mgmt_id', 'idx_indicator');
            $table->index('subdomain', 'idx_subdomain');
            $table->index('cluster', 'idx_cluster');

            $table->foreign('indicator_mgmt_id', 'fk_mgmt_kb_indicator')
                ->references('id')->on('indicator_managements')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_mgmt_kb_strategies');
    }
}
