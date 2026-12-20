<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePerformancePerRegionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('performance_per_regions')) {
            return;
        }

        Schema::create('performance_per_regions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('region_id');
            $table->unsignedBigInteger('i_id');
            $table->integer('year');
            $table->integer('type');
            $table->integer('total_puskesmas');
            $table->float('numerator');
            $table->float('denominator');
            $table->float('result');
            $table->boolean('is_validated');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('region_id')->references('id')->on('regions');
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
        Schema::dropIfExists('performance_per_regions');
    }
}
