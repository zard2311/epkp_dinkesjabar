<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePerizinanInstrument2sTable extends Migration
{
    public function up()
    {
        Schema::create('perizinan_instrument2s', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('identity_id');

            // III.C BANGUNAN PUSKESMAS (Ya=1, Tidak=0)
            $table->tinyInteger('bangunan_q1')->nullable();
            $table->tinyInteger('bangunan_q2')->nullable();
            $table->tinyInteger('bangunan_q3')->nullable();
            $table->tinyInteger('bangunan_q4')->nullable();
            $table->tinyInteger('bangunan_q5')->nullable();
            $table->tinyInteger('bangunan_q6')->nullable();
            $table->tinyInteger('bangunan_q7')->nullable();
            $table->tinyInteger('bangunan_q8')->nullable();
            $table->tinyInteger('bangunan_q9')->nullable();
            $table->tinyInteger('bangunan_q10')->nullable();
            $table->tinyInteger('bangunan_q11')->nullable();
            $table->tinyInteger('bangunan_q12')->nullable();
            $table->tinyInteger('bangunan_q13')->nullable();
            $table->tinyInteger('bangunan_q14')->nullable();
            $table->tinyInteger('bangunan_q15')->nullable();
            $table->tinyInteger('bangunan_q16')->nullable();
            $table->tinyInteger('bangunan_q17')->nullable();
            $table->tinyInteger('bangunan_q18')->nullable();
            $table->tinyInteger('bangunan_q19')->nullable();
            $table->tinyInteger('bangunan_q20')->nullable();
            $table->tinyInteger('bangunan_q21')->nullable();
            $table->tinyInteger('bangunan_q22')->nullable();
            $table->tinyInteger('bangunan_q23')->nullable();
            $table->tinyInteger('bangunan_q24')->nullable();
            $table->tinyInteger('bangunan_q25')->nullable();
            $table->tinyInteger('bangunan_q26')->nullable();
            $table->tinyInteger('bangunan_q27')->nullable();
            $table->tinyInteger('bangunan_q28')->nullable();
            $table->tinyInteger('bangunan_q29')->nullable();
            $table->tinyInteger('bangunan_q30')->nullable();
            $table->tinyInteger('bangunan_q31')->nullable();
            $table->tinyInteger('bangunan_q32')->nullable();
            $table->tinyInteger('bangunan_q33')->nullable();
            $table->tinyInteger('bangunan_q34')->nullable();
            $table->tinyInteger('bangunan_q35')->nullable();
            $table->tinyInteger('bangunan_q36')->nullable();
            $table->tinyInteger('bangunan_q37')->nullable();
            $table->tinyInteger('bangunan_q38')->nullable();
            $table->tinyInteger('bangunan_q39')->nullable();
            $table->tinyInteger('bangunan_q40')->nullable();
            $table->tinyInteger('bangunan_q41')->nullable();
            $table->tinyInteger('bangunan_q42')->nullable();

            // Rekap dan skor
            $table->integer('bangunan_total_ya')->default(0);
            $table->integer('bangunan_total_terisi')->default(0);
            $table->decimal('bangunan_persentase', 5, 2)->default(0);
            // 0 / 5 / 10 sesuai parameter bangunan
            $table->tinyInteger('bangunan_skor')->default(0);

            $table->timestamps();

            $table->foreign('identity_id')->references('id')->on('perizinan_identities')->onDelete('cascade');
            $table->unique('identity_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinan_instrument2s');
    }
}

