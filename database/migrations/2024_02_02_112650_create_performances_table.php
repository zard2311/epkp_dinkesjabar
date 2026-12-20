<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePerformancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('performances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('a_id');
            $table->unsignedBigInteger('sa_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('i_id');
            $table->float('numerator');
            $table->float('denominator');
            $table->float('result');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('a_id')->references('id')->on('assessments');
            $table->foreign('sa_id')->references('id')->on('sub_assessments');
            $table->foreign('i_id')->references('id')->on('indicators');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('performances');
    }
}
