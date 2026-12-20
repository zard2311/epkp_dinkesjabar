<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecMgmtRecommendationsSeeder extends Seeder
{
    const VERSION_LABEL = 'v1.0-cluster1';

    public function run()
    {
        if (!\Schema::hasTable('rec_mgmt_recommendations')) {
            if ($this->command) {
                $this->command->warn('RecMgmtRecommendationsSeeder: tabel belum ada.');
            }

            return;
        }

        $path = database_path('seeders/data/rec_mgmt_recommendations_seed.json');
        if (!is_readable($path)) {
            if ($this->command) {
                $this->command->error('File seed tidak ditemukan. Jalankan: python ta_research/06_IMPORT/cluster1_preseed_recommendations.py');
            }

            return;
        }

        $versionId = DB::table('rec_model_versions')
            ->where('cluster_scope', '1')
            ->where('version_label', self::VERSION_LABEL)
            ->value('id');

        if (!$versionId) {
            if ($this->command) {
                $this->command->error('Versi model v1.0-cluster1 belum ada. Jalankan RecModelVersionCluster1Seeder dulu.');
            }

            return;
        }

        $kbMap = DB::table('rec_mgmt_kb_strategies')
            ->pluck('id', 'kb_row_id')
            ->all();

        $rows = json_decode(file_get_contents($path), true);
        if (!is_array($rows)) {
            if ($this->command) {
                $this->command->error('JSON seed tidak valid.');
            }

            return;
        }

        DB::transaction(function () use ($rows, $versionId, $kbMap) {
            DB::table('rec_mgmt_verifier_log')->delete();
            DB::table('rec_mgmt_recommendations')->delete();

            $batch = [];
            $now = now();
            foreach ($rows as $row) {
                $kbRowId = (int) ($row['kb_row_id'] ?? 0);
                $batch[] = [
                    'indicator_mgmt_id' => (int) $row['indicator_mgmt_id'],
                    'urgency_level' => $row['urgency_level'],
                    'rec_rank' => (int) $row['rec_rank'],
                    'kb_strategy_id' => $kbMap[$kbRowId] ?? null,
                    'cosine_score' => (float) $row['cosine_score'],
                    'skor_trigger' => (int) $row['skor_trigger'],
                    'recommendation_text_short' => $row['recommendation_text_short'],
                    'recommendation_text_full' => $row['recommendation_text_full'],
                    'version_id' => $versionId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($batch, 200) as $chunk) {
                DB::table('rec_mgmt_recommendations')->insert($chunk);
            }
        });

        if ($this->command) {
            $count = DB::table('rec_mgmt_recommendations')->count();
            $this->command->info("RecMgmtRecommendationsSeeder: {$count} baris diinsert.");
        }
    }
}
