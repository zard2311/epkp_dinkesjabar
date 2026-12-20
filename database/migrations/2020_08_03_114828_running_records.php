<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RunningRecords extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('running_records', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_participant');
            $table->date('run_date');
            $table->time('duration');
            $table->string('distance');
            $table->string('run_data');
            $table->string('run_photo');
            $table->string('status');
            $table->timestamps();

            $table->foreign('id_participant')->references('id')->on('participants');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
