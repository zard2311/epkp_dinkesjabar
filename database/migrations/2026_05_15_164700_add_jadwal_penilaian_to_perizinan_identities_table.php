<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJadwalPenilaianToPerizinanIdentitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('perizinan_identities', 'jadwal_penilaian_lapangan_at')) {
            Schema::table('perizinan_identities', function (Blueprint $table) {
                $table->dateTime('jadwal_penilaian_lapangan_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('perizinan_identities', function (Blueprint $table) {
            $table->dropColumn('jadwal_penilaian_lapangan_at');
        });
    }
}
