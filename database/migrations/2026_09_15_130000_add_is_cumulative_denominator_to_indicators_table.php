<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIsCumulativeDenominatorToIndicatorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('indicators', function (Blueprint $table) {
            if (!Schema::hasColumn('indicators', 'is_cumulative_denominator')) {
                $table->boolean('is_cumulative_denominator')->default(0)->after('is_times');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('indicators', function (Blueprint $table) {
            if (Schema::hasColumn('indicators', 'is_cumulative_denominator')) {
                $table->dropColumn('is_cumulative_denominator');
            }
        });
    }
}
