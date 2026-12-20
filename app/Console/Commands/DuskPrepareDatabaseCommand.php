<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DuskPrepareDatabaseCommand extends Command
{
    protected $signature = 'dusk:prepare-database
                            {--from=epkp : Database sumber (development)}
                            {--to=epkp_dusk : Database khusus Dusk}
                            {--fresh : Drop database tujuan dulu lalu salin ulang}
                            {--lite : Abaikan tabel besar yang tidak dipakai Dusk (log_activities, jobs, failed_jobs, cache)}
                            {--exclude-tables= : Tabel tambahan yang di-skip (koma, mis. log_activities,jobs)}';

    protected $description = 'Salin database development ke database terpisah untuk Laravel Dusk (isolasi dari data dev)';

    /** Tabel besar yang tidak diperlukan untuk uji Dusk report/rekomendasi. */
    protected $liteExcludes = [
        'log_activities',
        'jobs',
        'failed_jobs',
        'cache',
    ];

    public function handle()
    {
        $from = $this->option('from');
        $to = $this->option('to');

        if ($from === $to) {
            $this->error('Database sumber dan tujuan tidak boleh sama.');

            return 1;
        }

        $host = config('database.connections.mysql.host', '127.0.0.1');
        $port = (int) config('database.connections.mysql.port', 3306);
        $user = config('database.connections.mysql.username', 'root');
        $pass = config('database.connections.mysql.password', '');

        $mysql = $this->resolveBinary('mysql');
        $mysqldump = $this->resolveBinary('mysqldump');

        if (!$mysql || !$mysqldump) {
            $this->error('mysql/mysqldump tidak ditemukan. Set MYSQL_BIN_PATH di .env (contoh: C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin)');

            return 1;
        }

        $auth = $pass !== '' ? '-p' . escapeshellarg($pass) : '';
        $hostArg = '-h' . escapeshellarg($host);
        $portArg = '--port=' . $port;

        $excludes = $this->resolveExcludeTables();
        if (!empty($excludes)) {
            $this->warn('Tabel di-skip: ' . implode(', ', $excludes));
            $this->line('  (hemat waktu — log_activities saja ~500 MB di DB Anda)');
        }

        if ($this->option('fresh')) {
            $this->info("Menghentikan koneksi aktif ke [{$to}]...");
            $this->killConnections($mysql, $hostArg, $portArg, $user, $auth, $to);

            $this->info("Drop database [{$to}]...");
            $dropSql = 'DROP DATABASE IF EXISTS `' . str_replace('`', '``', $to) . '`;';
            $this->runMysqlSql($mysql, $hostArg, $portArg, $user, $auth, $dropSql);
        }

        $this->info("Membuat database [{$to}]...");
        $createSql = 'CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '``', $to) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;';
        $createOut = [];
        $createCode = 0;
        $this->runMysqlSql($mysql, $hostArg, $portArg, $user, $auth, $createSql, $createOut, $createCode);
        if ($createCode !== 0) {
            $this->error('Gagal membuat database. Kemungkinan masih ada proses salin lama yang berjalan.');
            $this->line('Jalankan: php storage/kill_stuck_db_copy.php');
            $this->line('Lalu ulangi dengan: php artisan dusk:prepare-database --fresh --lite');

            return 1;
        }

        $sizeHint = $this->option('lite') ? '5–15 menit' : '20–45 menit';
        $this->info("Menyalin [{$from}] → [{$to}] (perkiraan {$sizeHint}, jangan Ctrl+C)...");
        $this->line('  Progress tidak tampil di terminal — ini normal untuk mysqldump.');

        $excludeArgs = '';
        foreach ($excludes as $table) {
            $excludeArgs .= ' --ignore-table=' . escapeshellarg($from . '.' . $table);
        }

        $dumpCmd = sprintf(
            '%s %s %s -u%s %s --single-transaction --routines --triggers%s %s',
            escapeshellarg($mysqldump),
            $hostArg,
            $portArg,
            escapeshellarg($user),
            $auth,
            $excludeArgs,
            escapeshellarg($from)
        );

        $importCmd = sprintf(
            '%s %s %s -u%s %s %s',
            escapeshellarg($mysql),
            $hostArg,
            $portArg,
            escapeshellarg($user),
            $auth,
            escapeshellarg($to)
        );

        $fullCmd = $dumpCmd . ' | ' . $importCmd;
        passthru($fullCmd, $exitCode);

        if ($exitCode !== 0) {
            $this->error('Gagal menyalin database.');

            return 1;
        }

        $this->line('');
        $this->info("Selesai. Database Dusk: [{$to}]");
        $this->line('Langkah berikutnya:');
        $this->line('  1. Pastikan .env.dusk.local berisi DB_DATABASE=' . $to);
        $this->line('  2. php artisan dusk:seed-cluster1 --env=dusk.local  (tabel rec_mgmt_* Klaster 1)');
        $this->line('  3. Pastikan APP_KEY di .env.dusk.local SAMA dengan .env (hindari MAC invalid)');
        $this->line('  4. Terminal 1: php artisan serve --host=127.0.0.1 --port=8000');
        $this->line('  5. Terminal 2: php artisan dusk --filter=GroupI');

        return 0;
    }

    /**
     * @return array<int, string>
     */
    protected function resolveExcludeTables()
    {
        $extra = array_filter(array_map('trim', explode(',', (string) $this->option('exclude-tables'))));
        $lite = $this->option('lite') ? $this->liteExcludes : [];

        return array_values(array_unique(array_merge($lite, $extra)));
    }

    protected function killConnections($mysql, $hostArg, $portArg, $user, $auth, $database)
    {
        $listCmd = sprintf(
            '%s %s %s -u%s %s -N -e %s',
            escapeshellarg($mysql),
            $hostArg,
            $portArg,
            escapeshellarg($user),
            $auth,
            escapeshellarg("SELECT id FROM information_schema.processlist WHERE db = '" . str_replace("'", "''", $database) . "' AND id != CONNECTION_ID()")
        );

        exec($listCmd . ' 2>&1', $ids, $code);
        if ($code !== 0) {
            return;
        }

        foreach ($ids as $id) {
            $id = (int) trim($id);
            if ($id > 0) {
                $this->runMysqlSql($mysql, $hostArg, $portArg, $user, $auth, 'KILL ' . $id);
            }
        }
    }

    protected function runMysqlSql($mysql, $hostArg, $portArg, $user, $auth, $sql, &$out = null, &$code = null)
    {
        $cmd = sprintf(
            '%s %s %s -u%s %s -e %s',
            escapeshellarg($mysql),
            $hostArg,
            $portArg,
            escapeshellarg($user),
            $auth,
            escapeshellarg($sql)
        );
        exec($cmd . ' 2>&1', $out, $code);
    }

    /**
     * @param string $binary
     * @return string|null
     */
    protected function resolveBinary($binary)
    {
        $customPath = rtrim((string) env('MYSQL_BIN_PATH', ''), '\\/');
        if ($customPath !== '') {
            $candidate = $customPath . DIRECTORY_SEPARATOR . $binary . (DIRECTORY_SEPARATOR === '\\' ? '.exe' : '');
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        $paths = explode(PATH_SEPARATOR, getenv('PATH') ?: '');
        $suffix = DIRECTORY_SEPARATOR === '\\' ? '.exe' : '';

        foreach ($paths as $dir) {
            $candidate = rtrim($dir, '\\/') . DIRECTORY_SEPARATOR . $binary . $suffix;
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        $laragonGlobs = [
            'C:/laragon/bin/mysql/mysql-*/bin/' . $binary . '.exe',
            'C:/laragon/bin/mariadb/mariadb-*/bin/' . $binary . '.exe',
        ];

        foreach ($laragonGlobs as $pattern) {
            $matches = glob($pattern);
            if (!empty($matches)) {
                rsort($matches);

                return $matches[0];
            }
        }

        return null;
    }
}
