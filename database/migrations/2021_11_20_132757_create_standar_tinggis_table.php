<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStandarTinggisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('standar_tinggis', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('usia');
            $table->string('jenis_kelamin');
            $table->string('var1');
            $table->string('var2');
            $table->string('var3');
            $table->string('var4');
            $table->string('var5');
            $table->string('var6');
            $table->string('var7');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('standar_tinggis');
    }
}
