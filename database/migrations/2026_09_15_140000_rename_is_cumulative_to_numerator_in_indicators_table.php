<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RenameIsCumulativeToNumeratorInIndicatorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('indicators', function (Blueprint $table) {
            // Hapus kolom lama jika ada
            if (Schema::hasColumn('indicators', 'is_cumulative_denominator')) {
                $table->dropColumn('is_cumulative_denominator');
            }
            // Tambah kolom baru
            if (!Schema::hasColumn('indicators', 'is_cumulative_numerator')) {
                $table->boolean('is_cumulative_numerator')->default(0)->after('is_times');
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
            if (Schema::hasColumn('indicators', 'is_cumulative_numerator')) {
                $table->dropColumn('is_cumulative_numerator');
            }
            if (!Schema::hasColumn('indicators', 'is_cumulative_denominator')) {
                $table->boolean('is_cumulative_denominator')->default(0)->after('is_times');
            }
        });
    }
}
