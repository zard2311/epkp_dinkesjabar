<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLndikatorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Indikators', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_pelayanan');
            $table->string('name');
            $table->string('slug');
            $table->integer('pengumpulan_data');
            $table->integer('pelaporan_data');
            $table->integer('analisis_data');
            $table->string('desc_numerator');
            $table->string('desc_denominator');
            $table->timestamps();
            $table->foreign('id_pelayanan')->references('id')->on('pelayanans');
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
        Schema::dropIfExists('lndikators');
    }
}
