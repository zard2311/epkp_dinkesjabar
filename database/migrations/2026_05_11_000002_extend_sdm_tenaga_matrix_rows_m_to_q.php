<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ExtendSdmTenagaMatrixRowsMToQ extends Migration
{
    private static function emptyRow(): array
    {
        return ['pns' => 0, 'pppk' => 0, 'non_pns' => 0, 'pensiun' => 0];
    }

    private static function newKeys(): array
    {
        return ['m', 'n', 'o', 'p', 'q'];
    }

    public function up()
    {
        $rows = DB::table('perizinan_instrument6s')->whereNotNull('sdm_tenaga_matrix')->get(['id', 'sdm_tenaga_matrix']);
        $empty = self::emptyRow();
        foreach ($rows as $row) {
            $data = json_decode($row->sdm_tenaga_matrix, true);
            if (!is_array($data)) {
                continue;
            }
            $changed = false;
            foreach (self::newKeys() as $k) {
                if (!isset($data[$k]) || !is_array($data[$k])) {
                    $data[$k] = $empty;
                    $changed = true;
                }
            }
            if ($changed) {
                DB::table('perizinan_instrument6s')->where('id', $row->id)->update([
                    'sdm_tenaga_matrix' => json_encode($data),
                ]);
            }
        }
    }

    public function down()
    {
        $rows = DB::table('perizinan_instrument6s')->whereNotNull('sdm_tenaga_matrix')->get(['id', 'sdm_tenaga_matrix']);
        foreach ($rows as $row) {
            $data = json_decode($row->sdm_tenaga_matrix, true);
            if (!is_array($data)) {
                continue;
            }
            foreach (self::newKeys() as $k) {
                unset($data[$k]);
            }
            DB::table('perizinan_instrument6s')->where('id', $row->id)->update([
                'sdm_tenaga_matrix' => json_encode($data),
            ]);
        }
    }
}
