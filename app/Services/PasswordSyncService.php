<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * PasswordSyncService
 *
 * Menyinkronkan perubahan password admin ke seluruh database tahun
 * (dinkes_epkp2025, dinkes_epkp2026, dinkes_epkp2027, dst.)
 * secara otomatis tanpa perlu hardcode daftar database.
 */
class PasswordSyncService
{
    /**
     * Prefix nama database yang akan disinkronkan.
     */
    const DB_PREFIX = 'dinkes_epkp';

    /**
     * Sinkronkan password ke semua database tahun yang tersedia.
     *
     * @param  string  $email          Email akun yang passwordnya diubah
     * @param  string  $hashedPassword Password baru yang sudah di-hash (bcrypt)
     * @param  string|null  $skipDb    Database yang sudah diupdate (skip agar tidak duplikat)
     * @return array                   Hasil sinkronisasi per database
     */
    public static function syncToAllDatabases(string $email, string $hashedPassword, ?string $skipDb = null): array
    {
        $results  = [];
        $databases = self::getAvailableDatabases();

        foreach ($databases as $dbName) {
            // Lewati database yang sudah diupdate oleh proses utama
            if ($skipDb && $dbName === $skipDb) {
                $results[$dbName] = ['status' => 'skipped', 'reason' => 'database aktif — sudah diupdate'];
                continue;
            }

            try {
                $updated = self::updatePasswordInDatabase($dbName, $email, $hashedPassword);

                if ($updated > 0) {
                    $results[$dbName] = ['status' => 'success', 'rows_updated' => $updated];
                    Log::info("[PasswordSync] Password berhasil diupdate di {$dbName} untuk email: {$email}");
                } else {
                    // Akun dengan email ini tidak ada di database tersebut — bukan error
                    $results[$dbName] = ['status' => 'not_found', 'reason' => 'akun tidak ditemukan di database ini'];
                }
            } catch (\Exception $e) {
                $results[$dbName] = ['status' => 'error', 'reason' => $e->getMessage()];
                Log::error("[PasswordSync] Gagal update password di {$dbName} untuk email {$email}: " . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Dapatkan daftar semua database tahun yang tersedia di server secara dinamis.
     * Query: SHOW DATABASES LIKE 'dinkes_epkp%'
     * Sehingga database tahun baru (2027, 2028, dst.) otomatis tercakup.
     *
     * @return array
     */
    public static function getAvailableDatabases(): array
    {
        try {
            $prefix = self::DB_PREFIX;

            // CATATAN: SHOW DATABASES LIKE tidak mendukung PDO parameter binding (?).
            // Gunakan string interpolation dengan PDO::quote() atau rawQuery yang aman.
            // Prefix hanya berisi huruf/angka sehingga tidak ada risiko SQL injection.
            $safeLikePattern = addslashes($prefix) . '%';
            $results = DB::select("SHOW DATABASES LIKE '{$safeLikePattern}'");

            // Kolom hasil SHOW DATABASES berbentuk: Database (dinkes_epkp%)
            $databases = array_map(function ($row) {
                $row = (array) $row;
                return array_values($row)[0];
            }, $results);

            // Urutkan berdasarkan nama (tahun asc)
            sort($databases);

            return $databases;
        } catch (\Exception $e) {
            Log::error('[PasswordSync] Gagal mendeteksi daftar database: ' . $e->getMessage());
            // Fallback ke daftar statis jika query gagal
            return ['dinkes_epkp2025', 'dinkes_epkp2026'];
        }
    }

    /**
     * Update password pada database tertentu menggunakan koneksi sementara.
     *
     * @param  string  $dbName
     * @param  string  $email
     * @param  string  $hashedPassword
     * @return int  Jumlah baris yang diupdate
     */
    private static function updatePasswordInDatabase(string $dbName, string $email, string $hashedPassword): int
    {
        // Nama koneksi unik per database agar tidak konflik dengan koneksi aktif
        $connectionName = 'epkp_sync_' . $dbName;

        // Salin konfigurasi dari koneksi mysql utama, ganti nama database-nya
        $config = config('database.connections.mysql');
        $config['database'] = $dbName;

        // Daftarkan koneksi sementara
        Config::set("database.connections.{$connectionName}", $config);

        try {
            $updated = DB::connection($connectionName)
                ->table('admins')
                ->whereNull('deleted_at')  // Hormati SoftDeletes
                ->where('email', $email)
                ->update([
                    'password'   => $hashedPassword,
                    'updated_at' => now(),
                ]);

            return $updated;
        } finally {
            // Selalu bersihkan koneksi sementara setelah digunakan
            DB::disconnect($connectionName);
            Config::offsetUnset("database.connections.{$connectionName}");
        }
    }

    /**
     * Dapatkan daftar database yang diperbolehkan untuk login/switch,
     * dengan label yang ramah pengguna.
     * Metode ini digunakan oleh Middleware dan LoginController.
     *
     * @return array  ['dinkes_epkp2026' => 'EPKP Tahun 2026 (Terkini)', ...]
     */
    public static function getAllowedDatabasesWithLabels(): array
    {
        $databases = self::getAvailableDatabases();

        if (empty($databases)) {
            // Fallback minimal
            return [
                'dinkes_epkp2026' => 'EPKP Tahun 2026',
                'dinkes_epkp2025' => 'EPKP Tahun 2025',
            ];
        }

        // Tahun terbesar = database terkini
        $latestDb = end($databases);
        $result   = [];

        foreach ($databases as $dbName) {
            // Ekstrak tahun dari nama database (dinkes_epkp2026 → 2026)
            $year  = str_replace(self::DB_PREFIX, '', $dbName);
            $label = "EPKP Tahun {$year}";

            if ($dbName === $latestDb) {
                $label .= ' (Terkini)';
            } else {
                $label .= ' (Arsip/Riwayat)';
            }

            $result[$dbName] = $label;
        }

        // Urutkan dari terbaru ke terlama untuk tampilan dropdown
        return array_reverse($result, true);
    }
}
