<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIndicatorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('indicators', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('c_id');
            $table->unsignedBigInteger('sc_id');
            $table->string('name');
            $table->text('desc')->nullable();
            $table->integer('target');
            $table->integer('target_type');
            $table->string('desc_numerator');
            $table->string('desc_denominator');
            $table->string('unit')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('c_id')->references('id')->on('categories');
            $table->foreign('sc_id')->references('id')->on('sub_categories');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('indicators');
    }
}
