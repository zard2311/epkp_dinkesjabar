<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MergeSdmTenagaNonPnsColumns extends Migration
{
    private static function rowKeys(): array
    {
        return ['a1', 'a2', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q'];
    }

    public function up()
    {
        $rows = DB::table('perizinan_instrument6s')->whereNotNull('sdm_tenaga_matrix')->get(['id', 'sdm_tenaga_matrix']);
        foreach ($rows as $row) {
            $data = json_decode($row->sdm_tenaga_matrix, true);
            if (!is_array($data)) {
                continue;
            }
            foreach (self::rowKeys() as $rk) {
                if (!isset($data[$rk]) || !is_array($data[$rk])) {
                    $data[$rk] = ['pns' => 0, 'pppk' => 0, 'non_pns' => 0, 'pensiun' => 0];

                    continue;
                }
                $r = $data[$rk];
                if (array_key_exists('non_pns', $r)) {
                    $nonPns = (int) $r['non_pns'];
                } else {
                    $nonPns = (int) ($r['ns'] ?? 0) + (int) ($r['ppt_daerah'] ?? 0) + (int) ($r['lain'] ?? 0);
                }
                $data[$rk] = [
                    'pns' => max(0, min(99999, (int) ($r['pns'] ?? 0))),
                    'pppk' => max(0, min(99999, (int) ($r['pppk'] ?? 0))),
                    'non_pns' => max(0, min(99999, $nonPns)),
                    'pensiun' => max(0, min(99999, (int) ($r['pensiun'] ?? 0))),
                ];
            }
            DB::table('perizinan_instrument6s')->where('id', $row->id)->update([
                'sdm_tenaga_matrix' => json_encode($data),
            ]);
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
            foreach (self::rowKeys() as $rk) {
                if (!isset($data[$rk]) || !is_array($data[$rk])) {
                    $data[$rk] = ['pns' => 0, 'pppk' => 0, 'ns' => 0, 'ppt_daerah' => 0, 'lain' => 0, 'pensiun' => 0];

                    continue;
                }
                $r = $data[$rk];
                $non = (int) ($r['non_pns'] ?? 0);
                $data[$rk] = [
                    'pns' => (int) ($r['pns'] ?? 0),
                    'pppk' => (int) ($r['pppk'] ?? 0),
                    'ns' => $non,
                    'ppt_daerah' => 0,
                    'lain' => 0,
                    'pensiun' => (int) ($r['pensiun'] ?? 0),
                ];
            }
            DB::table('perizinan_instrument6s')->where('id', $row->id)->update([
                'sdm_tenaga_matrix' => json_encode($data),
            ]);
        }
    }
}
