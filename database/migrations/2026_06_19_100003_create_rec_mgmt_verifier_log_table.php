<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecMgmtVerifierLogTable extends Migration
{
    public function up()
    {
        Schema::create('rec_mgmt_verifier_log', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('management_id');
            $table->unsignedInteger('verifier_admin_id')->nullable();
            $table->unsignedInteger('puskesmas_admin_id')->nullable();
            $table->unsignedTinyInteger('skor_value');
            $table->enum('urgency_level', ['TINGGI', 'SEDANG']);
            $table->unsignedBigInteger('selected_rec_id')->nullable();
            $table->text('rendered_text');
            $table->enum('action', ['AI_SUGGEST', 'MANUAL_EDIT', 'REJECT']);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->index('management_id', 'idx_management');

            $table->foreign('management_id', 'fk_mgmt_log_management')
                ->references('id')->on('managements')
                ->onDelete('cascade');
            $table->foreign('selected_rec_id', 'fk_mgmt_log_rec')
                ->references('id')->on('rec_mgmt_recommendations')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_mgmt_verifier_log');
    }
}
