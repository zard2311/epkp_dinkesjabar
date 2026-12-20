<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

/**
 * Siapkan schema + seed rekomendasi Cluster 1 (Manajemen) di database Dusk.
 * Jalankan setelah dusk:prepare-database agar epkp_dusk punya tabel rec_mgmt_*.
 */
class DuskSeedCluster1Command extends Command
{
    protected $signature = 'dusk:seed-cluster1';

    protected $description = 'Migrate + seed TF-IDF Cluster 1 (rec_mgmt_*, 990 narasi) ke database Dusk';

    protected $migrations = [
        'database/migrations/2026_06_19_100000_create_rec_model_versions_table.php',
        'database/migrations/2026_06_19_100001_create_rec_mgmt_kb_strategies_table.php',
        'database/migrations/2026_06_19_100002_create_rec_mgmt_recommendations_table.php',
        'database/migrations/2026_06_19_100003_create_rec_mgmt_verifier_log_table.php',
    ];

    public function handle()
    {
        $database = config('database.connections.mysql.database');
        $suffix = (string) config('dusk.required_database_suffix', '_dusk');

        if (!config('dusk.allow_shared_database', false)
            && $suffix !== ''
            && stripos((string) $database, $suffix) === false) {
            $this->error("DB aktif [{$database}] bukan database Dusk. Set DB_DATABASE=epkp_dusk di .env.dusk.local");

            return 1;
        }

        $this->info("Database Dusk: [{$database}]");

        foreach ($this->migrations as $path) {
            $this->line('Migrate: ' . basename($path));
            Artisan::call('migrate', [
                '--path' => $path,
                '--force' => true,
            ]);
            $this->output->write(Artisan::output());
        }

        $tfidfDir = storage_path('app/tfidf/cluster1/tfidf_matrix.json');
        if (!is_file($tfidfDir)) {
            $this->warn('Artefak TF-IDF belum ada. Jalankan: python ta_research/06_IMPORT/cluster1_tfidf_offline.py');
        }

        $seedScript = base_path('storage/cluster1_seed_run.php');
        if (!is_file($seedScript)) {
            $this->error('storage/cluster1_seed_run.php tidak ditemukan.');

            return 1;
        }

        $this->info('Menjalankan seed Cluster 1...');
        passthru(PHP_BINARY . ' ' . escapeshellarg($seedScript), $code);
        if ($code !== 0) {
            return 1;
        }

        $counts = [
            'rec_mgmt_kb_strategies' => DB::table('rec_mgmt_kb_strategies')->count(),
            'rec_mgmt_recommendations' => DB::table('rec_mgmt_recommendations')->count(),
        ];

        $this->table(['Tabel', 'Baris'], collect($counts)->map(function ($c, $t) {
            return ['tabel' => $t, 'baris' => $c];
        })->values()->all());

        $this->info('Fixture discover: php storage/dusk_discover_group_i.php 5633');

        return 0;
    }
}
