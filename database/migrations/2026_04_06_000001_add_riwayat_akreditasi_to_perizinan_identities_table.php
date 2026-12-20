<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRiwayatAkreditasiToPerizinanIdentitiesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('perizinan_identities')) {
            return;
        }

        if (
            Schema::hasColumn('perizinan_identities', 'is_terakreditasi') ||
            Schema::hasColumn('perizinan_identities', 'tanggal_akreditasi') ||
            Schema::hasColumn('perizinan_identities', 'tanggal_berakhir_akreditasi') ||
            Schema::hasColumn('perizinan_identities', 'strata_akreditasi')
        ) {
            return;
        }

        Schema::table('perizinan_identities', function (Blueprint $table) {
            $table->tinyInteger('is_terakreditasi')->nullable()->after('website');
            $table->date('tanggal_akreditasi')->nullable()->after('is_terakreditasi');
            $table->date('tanggal_berakhir_akreditasi')->nullable()->after('tanggal_akreditasi');
            $table->string('strata_akreditasi', 30)->nullable()->after('tanggal_berakhir_akreditasi');
        });
    }

    public function down()
    {
        Schema::table('perizinan_identities', function (Blueprint $table) {
            $table->dropColumn([
                'is_terakreditasi',
                'tanggal_akreditasi',
                'tanggal_berakhir_akreditasi',
                'strata_akreditasi',
            ]);
        });
    }
}
