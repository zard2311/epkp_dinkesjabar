<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecMetaVersionSeeder extends Seeder
{
    const VERSION_LABEL = 'v2_2026q2';

    /**
     * Seed satu baris rec_meta_version (idempotent).
     */
    public function run()
    {
        DB::transaction(function () {
            $exists = DB::table('rec_meta_version')
                ->where('version_label', self::VERSION_LABEL)
                ->exists();

            if ($exists) {
                if ($this->command) {
                    $this->command->info('RecMetaVersionSeeder: ' . self::VERSION_LABEL . ' sudah ada, skip.');
                }

                return;
            }

            $kbPath = base_path('ta_research/02_OUTPUT_FINAL/kb_master_corpus.xlsx');
            $kbHash = null;

            if (is_readable($kbPath)) {
                $kbHash = hash_file('sha256', $kbPath);
            } elseif ($this->command) {
                $this->command->warn('RecMetaVersionSeeder: kb_master_corpus.xlsx tidak ditemukan, kb_master_hash = null.');
            }

            DB::table('rec_meta_version')
                ->where('is_active', 1)
                ->update(['is_active' => 0]);

            DB::table('rec_meta_version')->insert([
                'version_label' => self::VERSION_LABEL,
                'pipeline_config' => json_encode([
                    'description' => 'Initial version berbasis KB klaster 2-5, threshold cosine 0.05, fuzzy crisp 65/32',
                    'threshold' => 0.05,
                    'w_archetype' => 0.55,
                    'w_tfidf' => 0.45,
                    'top_n_families' => 5,
                    'top_n_rec' => 5,
                    'scope' => 'cluster_2_3_4_5',
                    'fuzzy_tinggi_min' => 65,
                    'fuzzy_sedang_min' => 32,
                ]),
                'total_narasi' => 1743,
                'indicator_covered' => 203,
                'threshold_value' => 0.050,
                'kb_master_hash' => $kbHash,
                'is_active' => 1,
                'created_at' => now(),
                'activated_at' => now(),
            ]);

            if ($this->command) {
                $this->command->info('RecMetaVersionSeeder: ' . self::VERSION_LABEL . ' inserted (hash: ' . ($kbHash ?: 'null') . ').');
            }
        });
    }
}
