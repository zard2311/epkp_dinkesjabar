<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePenilaiansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_indikator');
            $table->unsignedBigInteger('id_admin');
            $table->string('name');
            $table->integer('numerator');
            $table->integer('denominator');
            $table->string('tanggal_input');
            $table->string('bulan_input');
            $table->string('tahun_input');
            $table->foreign('id_indikator')->references('id')->on('indikators');
            $table->foreign('id_admin')->references('id')->on('admins');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('penilaians');
    }
}
