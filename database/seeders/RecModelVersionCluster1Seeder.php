<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecModelVersionCluster1Seeder extends Seeder
{
    const VERSION_LABEL = 'v1.0-cluster1';

    public function run()
    {
        if (!\Schema::hasTable('rec_model_versions')) {
            if ($this->command) {
                $this->command->warn('RecModelVersionCluster1Seeder: tabel rec_model_versions belum ada.');
            }

            return;
        }

        DB::transaction(function () {
            $exists = DB::table('rec_model_versions')
                ->where('cluster_scope', '1')
                ->where('version_label', self::VERSION_LABEL)
                ->exists();

            if ($exists) {
                if ($this->command) {
                    $this->command->info('RecModelVersionCluster1Seeder: sudah ada, skip.');
                }

                return;
            }

            $kbPath = base_path('kb_master_cluster1.xlsx');
            $kbHash = is_readable($kbPath) ? hash_file('sha256', $kbPath) : null;
            $vocabSize = 0;
            $summaryPath = storage_path('app/tfidf/cluster1/pipeline_summary.json');
            if (is_readable($summaryPath)) {
                $summary = json_decode(file_get_contents($summaryPath), true);
                $vocabSize = (int) ($summary['vocab_size'] ?? 0);
            }

            DB::table('rec_model_versions')
                ->where('cluster_scope', '1')
                ->where('is_active', 1)
                ->update(['is_active' => 0]);

            DB::table('rec_model_versions')->insert([
                'cluster_scope' => '1',
                'version_label' => self::VERSION_LABEL,
                'pipeline_config' => json_encode([
                    'description' => 'Cluster 1 TF-IDF + cosine similarity, query kolom berbeda per skor',
                    'threshold_cosine' => 0.100,
                    'skor_query_columns' => [
                        '0' => ['subdomain', 'root_cause_label'],
                        '4' => ['subdomain', 'strategy_name', 'intervention_family'],
                        '7' => ['subdomain', 'care_trigger', 'operational_flow'],
                    ],
                    'total_scenarios' => 550,
                    'scope' => 'cluster_1_manajemen',
                ]),
                'kb_master_hash' => $kbHash,
                'total_scenarios' => 550,
                'total_vocabulary' => $vocabSize,
                'threshold_value' => 0.100,
                'is_active' => 1,
                'created_at' => now(),
                'activated_at' => now(),
            ]);
        });
    }
}
