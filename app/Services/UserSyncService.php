<?php

namespace App\Services;

use App\Admins;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * UserSyncService
 *
 * Menyinkronkan siklus hidup akun pengguna (Admins) ke seluruh database tahun
 * (dinkes_epkp2025, dinkes_epkp2026, dinkes_epkp2027, dst.):
 * - Pembuatan user baru (Create)
 * - Pembaruan profil & role (Update)
 * - Perubahan status aktif/blokir (Status)
 * - Penghapusan akun (Soft Delete)
 */
class UserSyncService
{
    /**
     * Dapatkan daftar database tahun yang tersedia.
     * Menggunakan PasswordSyncService::getAvailableDatabases() agar single source of truth.
     *
     * @return array
     */
    public static function getAvailableDatabases(): array
    {
        return PasswordSyncService::getAvailableDatabases();
    }

    /**
     * Sinkronkan user baru ke seluruh database lain.
     *
     * @param  Admins       $admin     Model Admins yang baru saja dibuat di database aktif
     * @param  array|string $roles     Role yang diberikan (nama role atau array nama role)
     * @param  string|null  $skipDb    Database aktif yang sudah dibuatkan user-nya
     * @return array                   Hasil proses per database
     */
    public static function syncCreateUser(Admins $admin, $roles, ?string $skipDb = null): array
    {
        $results   = [];
        $databases = self::getAvailableDatabases();
        $rolesList = is_array($roles) ? $roles : [$roles];

        foreach ($databases as $dbName) {
            if ($skipDb && $dbName === $skipDb) {
                $results[$dbName] = ['status' => 'skipped', 'reason' => 'database aktif'];
                continue;
            }

            try {
                $status = self::createUserInDatabase($dbName, $admin, $rolesList);
                $results[$dbName] = ['status' => $status];
                Log::info("[UserSync] syncCreateUser di {$dbName} untuk {$admin->email}: {$status}");
            } catch (\Exception $e) {
                $results[$dbName] = ['status' => 'error', 'reason' => $e->getMessage()];
                Log::error("[UserSync] Gagal syncCreateUser di {$dbName} untuk {$admin->email}: " . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Sinkronkan pembaruan user (nama, email, region_id, code, roles) ke database lain.
     *
     * @param  Admins       $admin     Model Admins dengan data terbaru
     * @param  array|string $roles     Role terbaru
     * @param  string|null  $skipDb    Database aktif
     * @param  string|null  $oldEmail  Email lama jika terjadi perubahan email
     * @return array
     */
    public static function syncUpdateUser(Admins $admin, $roles, ?string $skipDb = null, ?string $oldEmail = null): array
    {
        $results   = [];
        $databases = self::getAvailableDatabases();
        $rolesList = is_array($roles) ? $roles : [$roles];
        $targetEmail = $oldEmail ?: $admin->email;

        foreach ($databases as $dbName) {
            if ($skipDb && $dbName === $skipDb) {
                $results[$dbName] = ['status' => 'skipped', 'reason' => 'database aktif'];
                continue;
            }

            try {
                $status = self::updateUserInDatabase($dbName, $admin, $rolesList, $targetEmail);
                $results[$dbName] = ['status' => $status];
                Log::info("[UserSync] syncUpdateUser di {$dbName} untuk {$targetEmail}: {$status}");
            } catch (\Exception $e) {
                $results[$dbName] = ['status' => 'error', 'reason' => $e->getMessage()];
                Log::error("[UserSync] Gagal syncUpdateUser di {$dbName} untuk {$targetEmail}: " . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Sinkronkan update profil mandiri (nama, email, img) ke database lain.
     *
     * @param  Admins       $admin
     * @param  string|null  $skipDb
     * @param  string|null  $oldEmail
     * @return array
     */
    public static function syncProfile(Admins $admin, ?string $skipDb = null, ?string $oldEmail = null): array
    {
        $results   = [];
        $databases = self::getAvailableDatabases();
        $targetEmail = $oldEmail ?: $admin->email;

        foreach ($databases as $dbName) {
            if ($skipDb && $dbName === $skipDb) {
                $results[$dbName] = ['status' => 'skipped', 'reason' => 'database aktif'];
                continue;
            }

            try {
                $updated = self::executeInDatabase($dbName, function ($conn) use ($admin, $targetEmail) {
                    return $conn->table('admins')
                        ->whereNull('deleted_at')
                        ->where('email', $targetEmail)
                        ->update([
                            'name'       => $admin->name,
                            'email'      => $admin->email,
                            'img'        => $admin->img,
                            'updated_at' => now(),
                        ]);
                });

                $results[$dbName] = ['status' => 'success', 'rows_updated' => $updated];
                Log::info("[UserSync] syncProfile di {$dbName} untuk {$targetEmail}");
            } catch (\Exception $e) {
                $results[$dbName] = ['status' => 'error', 'reason' => $e->getMessage()];
                Log::error("[UserSync] Gagal syncProfile di {$dbName} untuk {$targetEmail}: " . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Sinkronkan status blokir/unblokir user.
     *
     * @param  string      $email
     * @param  int         $status  1 = aktif, 0 = blokir
     * @param  string|null $skipDb
     * @return array
     */
    public static function syncStatusUser(string $email, int $status, ?string $skipDb = null): array
    {
        $results   = [];
        $databases = self::getAvailableDatabases();

        foreach ($databases as $dbName) {
            if ($skipDb && $dbName === $skipDb) {
                $results[$dbName] = ['status' => 'skipped', 'reason' => 'database aktif'];
                continue;
            }

            try {
                $updated = self::executeInDatabase($dbName, function ($conn) use ($email, $status) {
                    return $conn->table('admins')
                        ->whereNull('deleted_at')
                        ->where('email', $email)
                        ->update([
                            'status'     => $status,
                            'updated_at' => now(),
                        ]);
                });

                $results[$dbName] = ['status' => 'success', 'rows_updated' => $updated];
                Log::info("[UserSync] syncStatusUser di {$dbName} untuk {$email} (status: {$status})");
            } catch (\Exception $e) {
                $results[$dbName] = ['status' => 'error', 'reason' => $e->getMessage()];
                Log::error("[UserSync] Gagal syncStatusUser di {$dbName} untuk {$email}: " . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Sinkronkan penghapusan user (Soft Delete) ke database lain.
     *
     * @param  string      $email
     * @param  string|null $skipDb
     * @return array
     */
    public static function syncDeleteUser(string $email, ?string $skipDb = null): array
    {
        $results   = [];
        $databases = self::getAvailableDatabases();

        foreach ($databases as $dbName) {
            if ($skipDb && $dbName === $skipDb) {
                $results[$dbName] = ['status' => 'skipped', 'reason' => 'database aktif'];
                continue;
            }

            try {
                $updated = self::executeInDatabase($dbName, function ($conn) use ($email) {
                    return $conn->table('admins')
                        ->whereNull('deleted_at')
                        ->where('email', $email)
                        ->update([
                            'deleted_at' => now(),
                            'updated_at' => now(),
                        ]);
                });

                $results[$dbName] = ['status' => 'success', 'rows_deleted' => $updated];
                Log::info("[UserSync] syncDeleteUser di {$dbName} untuk {$email}");
            } catch (\Exception $e) {
                $results[$dbName] = ['status' => 'error', 'reason' => $e->getMessage()];
                Log::error("[UserSync] Gagal syncDeleteUser di {$dbName} untuk {$email}: " . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Eksekusi closure di koneksi database tertentu lalu putus koneksi sementara.
     *
     * @param  string   $dbName
     * @param  \Closure $callback
     * @return mixed
     */
    private static function executeInDatabase(string $dbName, \Closure $callback)
    {
        $connectionName = 'epkp_usersync_' . $dbName;
        $config = config('database.connections.mysql');
        $config['database'] = $dbName;

        Config::set("database.connections.{$connectionName}", $config);

        try {
            $conn = DB::connection($connectionName);
            return $callback($conn);
        } finally {
            DB::disconnect($connectionName);
            Config::offsetUnset("database.connections.{$connectionName}");
        }
    }

    /**
     * Buat user baru (atau pulihkan/update jika sudah pernah ada) di database target.
     */
    private static function createUserInDatabase(string $dbName, Admins $admin, array $roleNames): string
    {
        return self::executeInDatabase($dbName, function ($conn) use ($admin, $roleNames) {
            $existing = $conn->table('admins')
                ->where('email', $admin->email)
                ->first();

            $adminData = [
                'name'       => $admin->name,
                'email'      => $admin->email,
                'password'   => $admin->password,
                'region_id'  => $admin->region_id,
                'code'       => $admin->code,
                'img'        => $admin->img ?: config('app.default_img'),
                'status'     => $admin->status ?? 1,
                'deleted_at' => null, // jika sebelumnya soft-deleted, restore
                'updated_at' => now(),
            ];

            if ($existing) {
                $targetAdminId = $existing->id;
                $conn->table('admins')->where('id', $targetAdminId)->update($adminData);
                $action = 'updated_existing';
            } else {
                $adminData['created_at'] = now();
                $targetAdminId = $conn->table('admins')->insertGetId($adminData);
                $action = 'created';
            }

            // Sinkronkan roles di model_has_roles
            self::syncRolesForAdmin($conn, $targetAdminId, $roleNames);

            return $action;
        });
    }

    /**
     * Update data user di database target berdasarkan email.
     */
    private static function updateUserInDatabase(string $dbName, Admins $admin, array $roleNames, string $targetEmail): string
    {
        return self::executeInDatabase($dbName, function ($conn) use ($admin, $roleNames, $targetEmail) {
            $existing = $conn->table('admins')
                ->where('email', $targetEmail)
                ->first();

            $adminData = [
                'name'       => $admin->name,
                'email'      => $admin->email,
                'region_id'  => $admin->region_id,
                'code'       => $admin->code,
                'updated_at' => now(),
            ];

            if ($existing) {
                $targetAdminId = $existing->id;
                $conn->table('admins')->where('id', $targetAdminId)->update($adminData);
                self::syncRolesForAdmin($conn, $targetAdminId, $roleNames);
                return 'updated';
            } else {
                // Jika akun belum ada di database tujuan, buatkan agar tetap sinkron
                $adminData['password']   = $admin->password;
                $adminData['img']        = $admin->img ?: config('app.default_img');
                $adminData['status']     = $admin->status ?? 1;
                $adminData['created_at'] = now();
                $targetAdminId = $conn->table('admins')->insertGetId($adminData);
                self::syncRolesForAdmin($conn, $targetAdminId, $roleNames);
                return 'created_missing';
            }
        });
    }

    /**
     * Sinkronkan roles pada tabel model_has_roles untuk admin di database target.
     */
    private static function syncRolesForAdmin($conn, int $adminId, array $roleNames): void
    {
        if (empty($roleNames)) {
            return;
        }

        // Cari ID role di target database berdasarkan nama role (guard admin)
        $roleIds = $conn->table('roles')
            ->whereIn('name', $roleNames)
            ->where('guard_name', 'admin')
            ->pluck('id')
            ->toArray();

        // Hapus role lama admin ini
        $conn->table('model_has_roles')
            ->where('model_id', $adminId)
            ->where('model_type', Admins::class)
            ->delete();

        // Insert role baru
        $insertData = [];
        foreach ($roleIds as $rId) {
            $insertData[] = [
                'role_id'    => $rId,
                'model_type' => Admins::class,
                'model_id'   => $adminId,
            ];
        }

        if (!empty($insertData)) {
            $conn->table('model_has_roles')->insert($insertData);
        }
    }
}
