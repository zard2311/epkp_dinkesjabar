<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class RecMgmtKbStrategiesSeeder extends Seeder
{
    public function run()
    {
        if (!\Schema::hasTable('rec_mgmt_kb_strategies')) {
            if ($this->command) {
                $this->command->warn('RecMgmtKbStrategiesSeeder: tabel belum ada.');
            }

            return;
        }

        $path = base_path('kb_master_cluster1.xlsx');
        if (!is_readable($path)) {
            if ($this->command) {
                $this->command->error('kb_master_cluster1.xlsx tidak ditemukan di root project.');
            }

            return;
        }

        $activeIds = DB::table('indicator_managements')
            ->whereNull('deleted_at')
            ->pluck('id')
            ->flip()
            ->all();

        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $header = array_shift($rows);
        $map = $this->headerMap($header);

        DB::transaction(function () use ($rows, $map, $activeIds) {
            DB::table('rec_mgmt_recommendations')->delete();
            DB::table('rec_mgmt_kb_strategies')->delete();

            $kbRowId = 0;
            foreach ($rows as $row) {
                $indicatorId = (int) ($row[$map['indicator_id']] ?? 0);
                if ($indicatorId === 0 || !isset($activeIds[$indicatorId])) {
                    continue;
                }

                $kbRowId++;

                DB::table('rec_mgmt_kb_strategies')->insert([
                    'kb_row_id' => $kbRowId,
                    'indicator_mgmt_id' => $indicatorId,
                    'scenario_num' => (int) ($row[$map['scenario_num']] ?? 1),
                    'root_cause_label' => (string) ($row[$map['root_cause_label']] ?? ''),
                    'strategy_name' => (string) ($row[$map['strategy_name']] ?? ''),
                    'domain' => (string) ($row[$map['domain']] ?? ''),
                    'subdomain' => (string) ($row[$map['subdomain']] ?? ''),
                    'intervention_family' => (string) ($row[$map['intervention_family']] ?? ''),
                    'care_trigger' => (string) ($row[$map['care_trigger']] ?? ''),
                    'operational_flow' => (string) ($row[$map['operational_flow']] ?? ''),
                    'cluster' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        if ($this->command) {
            $count = DB::table('rec_mgmt_kb_strategies')->count();
            $this->command->info("RecMgmtKbStrategiesSeeder: {$count} baris diinsert.");
        }
    }

    protected function headerMap(array $header): array
    {
        $map = [];
        foreach ($header as $col => $label) {
            $key = strtolower(trim((string) $label));
            $map[$key] = $col;
        }

        return $map;
    }
}
