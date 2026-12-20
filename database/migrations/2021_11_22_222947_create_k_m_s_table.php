<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKMSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('k_m_s', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_anak');
            $table->unsignedBigInteger('id_bulan');
            $table->float('berat');
            $table->float('tinggi');
            $table->float('lingkar_kepala');
            $table->float('tanggal_pemeriksaan');
            $table->timestamps();

            $table->foreign('id_anak')->references('id')->on('anaks');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('k_m_s');
    }
}
