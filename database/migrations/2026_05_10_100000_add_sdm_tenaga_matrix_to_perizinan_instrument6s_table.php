<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddSdmTenagaMatrixToPerizinanInstrument6sTable extends Migration
{
    private static function emptyMatrixPayload(): string
    {
        $keys = ['a1', 'a2', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q'];
        $row = ['pns' => 0, 'pppk' => 0, 'non_pns' => 0, 'pensiun' => 0];
        $data = [];
        foreach ($keys as $k) {
            $data[$k] = $row;
        }

        return json_encode($data);
    }

    public function up()
    {
        if (!Schema::hasTable('perizinan_instrument6s')) {
            return;
        }

        if (!Schema::hasColumn('perizinan_instrument6s', 'sdm_tenaga_matrix')) {
            Schema::table('perizinan_instrument6s', function (Blueprint $table) {
                $table->text('sdm_tenaga_matrix')->nullable()->after('sdm_update_aplikasi');
            });
        }

        $payload = self::emptyMatrixPayload();
        DB::table('perizinan_instrument6s')->whereNull('sdm_tenaga_matrix')->update(['sdm_tenaga_matrix' => $payload]);
    }

    public function down()
    {
        if (!Schema::hasTable('perizinan_instrument6s')) {
            return;
        }

        if (Schema::hasColumn('perizinan_instrument6s', 'sdm_tenaga_matrix')) {
            Schema::table('perizinan_instrument6s', function (Blueprint $table) {
                $table->dropColumn('sdm_tenaga_matrix');
            });
        }
    }
}
