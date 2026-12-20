<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePerizinanInstrument1sTable extends Migration
{
    public function up()
    {
        Schema::create('perizinan_instrument1s', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('identity_id');

            // III.A ORGANISASI MANAJEMEN
            $table->string('nomor_sertifikat_standar')->nullable();
            $table->date('tanggal_terbit_sertifikat_standar')->nullable();

            // Kategori puskesmas - wilayah kerja (1..4)
            // 1: Tidak Terpencil, 2: Perdesaan, 3: Perkotaan, 4: Terpencil, 5: Sangat Terpencil
            $table->tinyInteger('kategori_wilayah')->nullable();

            // Kategori puskesmas - kemampuan pelayanan (1..2)
            // 1: Non Rawat Inap, 2: Rawat Inap
            $table->tinyInteger('kategori_pelayanan')->nullable();

            // III.B LOKASI PUSKESMAS (Ya=1, Tidak=0)
            $table->tinyInteger('lokasi_q1')->nullable();
            $table->tinyInteger('lokasi_q2')->nullable();
            $table->tinyInteger('lokasi_q3')->nullable();
            $table->tinyInteger('lokasi_q4')->nullable();
            $table->tinyInteger('lokasi_q5')->nullable();
            $table->tinyInteger('lokasi_q6')->nullable();
            $table->tinyInteger('lokasi_q7')->nullable();
            $table->tinyInteger('lokasi_q8')->nullable();
            $table->tinyInteger('lokasi_q9')->nullable();
            $table->tinyInteger('lokasi_q10')->nullable();
            $table->tinyInteger('lokasi_q11')->nullable();
            $table->tinyInteger('lokasi_q12')->nullable();
            $table->tinyInteger('lokasi_q13')->nullable();
            $table->tinyInteger('lokasi_q14')->nullable();
            $table->tinyInteger('lokasi_q15')->nullable();
            $table->tinyInteger('lokasi_q16')->nullable();

            $table->integer('lokasi_total')->default(0);

            $table->timestamps();

            $table->foreign('identity_id')->references('id')->on('perizinan_identities')->onDelete('cascade');
            $table->unique('identity_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_instrument1s');
    }
}

