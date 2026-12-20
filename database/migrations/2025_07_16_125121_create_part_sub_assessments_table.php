<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePartSubAssessmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_sub_assessments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('a_id');
            $table->unsignedBigInteger('sa_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('cluster_type');
            $table->string('cluster_name');
            $table->float('sub_total_result')->default(0);
            $table->integer('total_filled')->default(0);
            $table->integer('total_verified')->default(0);
            $table->integer('status')->default(0);
            $table->float('sub_total_sa')->default(0);
            $table->integer('status_sa')->default(0);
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
        Schema::dropIfExists('part_sub_assessments');
    }
}
