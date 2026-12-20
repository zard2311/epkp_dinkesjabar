<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecVerifierLogTable extends Migration
{
    /**
     * Audit log verifikator.
     * FK → performances, admins, rec_recommendations.
     * Admin FK nullable agar ON DELETE SET NULL valid.
     */
    public function up()
    {
        Schema::create('rec_verifier_log', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('performance_id');
            $table->unsignedInteger('verifier_admin_id')->nullable()->comment('DINKES admin yang verifikasi');
            $table->unsignedInteger('puskesmas_admin_id')->nullable()->comment('Puskesmas admin sumber data');
            $table->enum('urgency_level', ['TINGGI', 'SEDANG', 'RENDAH']);
            $table->unsignedBigInteger('selected_rec_id')->nullable()->comment('NULL jika verifikator full-manual edit');
            $table->text('rendered_text')->comment('Final narasi dengan placeholder sudah disubstitusi');
            $table->enum('action', ['AI_SUGGEST', 'MANUAL_EDIT', 'REJECT']);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->index('performance_id', 'idx_performance');
            $table->index('verifier_admin_id', 'idx_verifier');
            $table->index('puskesmas_admin_id', 'idx_puskesmas');

            $table->foreign('performance_id', 'fk_verif_perf')
                ->references('id')->on('performances')
                ->onDelete('cascade');
            $table->foreign('verifier_admin_id', 'fk_verif_admin')
                ->references('id')->on('admins')
                ->onDelete('set null');
            $table->foreign('puskesmas_admin_id', 'fk_verif_pusk')
                ->references('id')->on('admins')
                ->onDelete('set null');
            $table->foreign('selected_rec_id', 'fk_verif_rec')
                ->references('id')->on('rec_recommendations')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rec_verifier_log');
    }
}
