<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBangunanSubcolumnsToPerizinanInstrument2sTable extends Migration
{
    /**
     * Kolom jawaban per-butir untuk III.C (40.a–e, 41.*, 42.*).
     */
    public function up()
    {
        $tableName = 'perizinan_instrument2s';
        $cols = array_merge(
            ['bangunan_q40_a', 'bangunan_q40_b', 'bangunan_q40_c', 'bangunan_q40_d', 'bangunan_q40_e'],
            [
                'bangunan_q41_a', 'bangunan_q41_b1', 'bangunan_q41_b2', 'bangunan_q41_c1', 'bangunan_q41_c2',
                'bangunan_q41_d', 'bangunan_q41_e', 'bangunan_q41_f', 'bangunan_q41_g', 'bangunan_q41_h',
                'bangunan_q41_i', 'bangunan_q41_j', 'bangunan_q41_k', 'bangunan_q41_l', 'bangunan_q41_m1',
                'bangunan_q41_m2', 'bangunan_q41_n', 'bangunan_q41_o', 'bangunan_q41_p', 'bangunan_q41_q',
            ],
            [
                'bangunan_q42_a', 'bangunan_q42_b', 'bangunan_q42_c', 'bangunan_q42_d', 'bangunan_q42_e',
                'bangunan_q42_f', 'bangunan_q42_g', 'bangunan_q42_h', 'bangunan_q42_i', 'bangunan_q42_j',
                'bangunan_q42_k',
            ]
        );

        if (!Schema::hasTable($tableName)) {
            return;
        }

        foreach ($cols as $col) {
            if (!Schema::hasColumn($tableName, $col)) {
                Schema::table($tableName, function (Blueprint $table) use ($col) {
                    $table->tinyInteger($col)->nullable();
                });
            }
        }
    }

    public function down()
    {
        $tableName = 'perizinan_instrument2s';
        $cols = array_merge(
            ['bangunan_q40_a', 'bangunan_q40_b', 'bangunan_q40_c', 'bangunan_q40_d', 'bangunan_q40_e'],
            [
                'bangunan_q41_a', 'bangunan_q41_b1', 'bangunan_q41_b2', 'bangunan_q41_c1', 'bangunan_q41_c2',
                'bangunan_q41_d', 'bangunan_q41_e', 'bangunan_q41_f', 'bangunan_q41_g', 'bangunan_q41_h',
                'bangunan_q41_i', 'bangunan_q41_j', 'bangunan_q41_k', 'bangunan_q41_l', 'bangunan_q41_m1',
                'bangunan_q41_m2', 'bangunan_q41_n', 'bangunan_q41_o', 'bangunan_q41_p', 'bangunan_q41_q',
            ],
            [
                'bangunan_q42_a', 'bangunan_q42_b', 'bangunan_q42_c', 'bangunan_q42_d', 'bangunan_q42_e',
                'bangunan_q42_f', 'bangunan_q42_g', 'bangunan_q42_h', 'bangunan_q42_i', 'bangunan_q42_j',
                'bangunan_q42_k',
            ]
        );

        foreach ($cols as $col) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, $col)) {
                Schema::table($tableName, function (Blueprint $table) use ($col) {
                    $table->dropColumn($col);
                });
            }
        }
    }
}
