<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DuskCleanDevPollutionCommand extends Command
{
    protected $signature = 'dusk:clean-dev-pollution
                            {--database=epkp : Database development yang akan dibersihkan}
                            {--dry-run : Hanya tampilkan jumlah baris, tanpa mengubah data}
                            {--force : Jalankan tanpa konfirmasi}';

    protected $description = 'Hapus teks rekomendasi sisa Dusk (DUSK_*) dari database development';

    public function handle()
    {
        $database = $this->option('database');

        if (stripos($database, 'dusk') !== false) {
            $this->warn("Database [{$database}] terlihat seperti database Dusk — gunakan dusk:prepare-database untuk reset penuh.");

            if (!$this->confirm('Lanjutkan bersihkan pollution di database ini?', false)) {
                return 0;
            }
        }

        $original = config('database.connections.mysql.database');
        config(['database.connections.mysql.database' => $database]);
        DB::purge('mysql');
        DB::reconnect('mysql');

        try {
            $count = DB::table('performances')
                ->where('recomendation', 'like', '%DUSK%')
                ->count();

            if ($count === 0) {
                $this->info("Tidak ada baris dengan teks DUSK di [{$database}].");

                return 0;
            }

            if ($this->option('dry-run')) {
                $this->info("[dry-run] {$count} baris performances.recomendation mengandung 'DUSK'.");

                return 0;
            }

            if (!$this->option('force') && !$this->confirm("Kosongkan rekomendasi pada {$count} baris di [{$database}]?", true)) {
                return 0;
            }

            $updated = DB::table('performances')
                ->where('recomendation', 'like', '%DUSK%')
                ->update(['recomendation' => null]);

            $this->info("Berhasil membersihkan {$updated} baris.");
        } finally {
            config(['database.connections.mysql.database' => $original]);
            DB::purge('mysql');
            DB::reconnect('mysql');
        }

        return 0;
    }
}
