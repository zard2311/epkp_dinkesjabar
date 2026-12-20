<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRetrievalKbTable extends Migration
{
    /**
     * Tabel retrieval_kb — corpus utama TF-IDF retrieval engine.
     * Berisi data rekomendasi historis yang sudah dikurasi oleh pipeline Python offline.
     * Laravel TIDAK pernah menulis ke tabel ini saat runtime.
     */
    public function up()
    {
        Schema::create('retrieval_kb', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('performance_id')->nullable()->comment('Traceability ke record asal di tabel performances');
            $table->unsignedBigInteger('a_id')->nullable()->comment('Assessment ID');
            $table->unsignedBigInteger('sa_id')->nullable()->comment('Sub-assessment ID');
            $table->unsignedBigInteger('user_id')->nullable()->comment('Verifikator user ID');
            $table->integer('year')->nullable()->comment('Tahun data historis');
            $table->integer('assessment_type')->nullable()->comment('Periode/triwulan assessment');
            $table->integer('cluster')->comment('Cluster routing: 2-5 = Track Kinerja');
            $table->string('category_name', 255)->comment('Nama kategori domain utama');
            $table->string('sub_category_name', 255)->nullable()->comment('Nama sub-kategori');
            $table->unsignedBigInteger('indicator_id')->nullable()->comment('FK ke indicators.id');
            $table->string('indicator_name', 500)->comment('Nama indikator — kunci Hard Filter #1');
            $table->tinyInteger('target_type')->comment('1=Higher is Better, 2=Lower is Better — kunci Hard Filter #3');
            $table->float('yearly_target')->nullable()->comment('Target tahunan untuk gap calculation');
            $table->float('actual_result')->nullable()->comment('Nilai capaian aktual');
            $table->float('gap_value')->nullable()->comment('Selisih absolut actual vs target');
            $table->float('gap_ratio')->nullable()->comment('Gap ternormalisasi berdasarkan target_type');
            $table->string('severity_level', 20)->comment('CRITICAL/WARNING/GOOD — kunci Hard Filter #2');
            $table->string('anomaly_flag', 50)->default('normal')->comment('normal, extreme_gap, invalid_percentage');
            $table->float('numerator')->nullable()->comment('Numerator asli untuk audit');
            $table->float('denominator')->nullable()->comment('Denominator asli untuk audit');
            $table->text('recommendation_raw')->nullable()->comment('Narasi asli verifikator — audit trail');
            $table->text('recommendation_clean')->comment('Teks sudah diproses pipeline Python — corpus utama TF-IDF');
            $table->timestamps();

            $table->index(['indicator_name', 'severity_level', 'target_type'], 'idx_kb_hard_filter');
            $table->index('cluster', 'idx_kb_cluster');
            $table->index('indicator_id', 'idx_kb_indicator_id');
            $table->index('performance_id', 'idx_kb_performance_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('retrieval_kb');
    }
}
