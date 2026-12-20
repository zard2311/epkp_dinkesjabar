<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeIndicatorManagementsValueColumnsToText extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('indicator_managements', function (Blueprint $table) {
            $table->text('value0')->nullable()->change();
            $table->text('value4')->nullable()->change();
            $table->text('value7')->nullable()->change();
            $table->text('value10')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('indicator_managements', function (Blueprint $table) {
            $table->string('value0', 255)->nullable()->change();
            $table->string('value4', 255)->nullable()->change();
            $table->string('value7', 255)->nullable()->change();
            $table->string('value10', 255)->nullable()->change();
        });
    }
}
