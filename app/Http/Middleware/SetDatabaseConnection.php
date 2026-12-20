<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\PasswordSyncService;
use App\Admins;

class SetDatabaseConnection
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Deteksi daftar database secara dinamis
        $allowedDatabases = $this->getAllowedDatabases();

        // Jika switching database via request parameter
        if ($request->has('switch_db') && array_key_exists($request->get('switch_db'), $allowedDatabases)) {
            session(['active_epkp_db' => $request->get('switch_db')]);
        }

        $activeDb = session('active_epkp_db', env('DB_DATABASE', 'dinkes_epkp2026'));

        if (!array_key_exists($activeDb, $allowedDatabases)) {
            $activeDb = array_key_first($allowedDatabases) ?? 'dinkes_epkp2026';
            session(['active_epkp_db' => $activeDb]);
        }

        // ── Ambil email admin yang sedang login SEBELUM database beralih ──
        $guardSessionKey = Auth::guard('admin')->getName();
        $sessionUserId   = session($guardSessionKey);
        $sessionEmail    = session('auth_admin_email');

        // Jika belum tersimpan di session, ambil dari user admin yang sedang aktif
        if (empty($sessionEmail) && !empty($sessionUserId)) {
            try {
                $currentAdmin = Auth::guard('admin')->user();
                if ($currentAdmin && !empty($currentAdmin->email)) {
                    $sessionEmail = $currentAdmin->email;
                    session(['auth_admin_email' => $sessionEmail]);
                }
            } catch (\Throwable $e) {
                // Abaikan jika belum bisa diambil
            }
        }

        // ── Switch koneksi database ──
        Config::set('database.connections.mysql.database', $activeDb);
        DB::purge('mysql');
        DB::reconnect('mysql');

        // ── Sinkronisasi user di database baru (TANPA PERNAH ME-REDIRECT!) ──
        if (!empty($sessionEmail)) {
            try {
                $cleanEmail = strtolower(trim((string) $sessionEmail));
                $matchedUser = Admins::whereRaw('LOWER(TRIM(email)) = ?', [$cleanEmail])->first();

                if ($matchedUser) {
                    $matchedId = (int) $matchedUser->getKey();
                    $storedId  = (int) $sessionUserId;

                    // Selalu perbarui objek user di guard dan session ID agar cocok dengan database aktif
                    Auth::guard('admin')->setUser($matchedUser);
                    session([$guardSessionKey => $matchedId]);
                    session(['auth_admin_email' => $matchedUser->email]);

                    if ($matchedId !== $storedId) {
                        Log::info("[SetDatabaseConnection] User '{$cleanEmail}' disinkron: ID {$storedId} -> {$matchedId} di DB '{$activeDb}'.");
                    }

                    // Reset cache Spatie Permission agar membaca permission dari DB aktif
                    app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
                } else {
                    // Akun tidak ada di DB aktif: bersihkan sesi auth secara senyap TANPA redirect,
                    // biarkan middleware auth:admin standar yang menangani redirect ke login.
                    Log::warning("[SetDatabaseConnection] User '{$cleanEmail}' tidak ditemukan di DB '{$activeDb}'. Reset sesi.");
                    // CATATAN: forgetUser() tidak tersedia di versi Laravel ini — gunakan logout() + forget session
                    try {
                        Auth::guard('admin')->logout();
                    } catch (\Throwable $logoutEx) {
                        // Jika logout() gagal, paksa hapus session key saja
                        session()->forget([$guardSessionKey, 'auth_admin_email', 'active_epkp_db']);
                    }
                    session()->forget([$guardSessionKey, 'auth_admin_email']);
                }
            } catch (\Throwable $e) {
                Log::error('[SetDatabaseConnection] Sinkronisasi user gagal: ' . $e->getMessage());
            }
        }

        // Share variables to all Blade views
        view()->share('activeEpkpDb', $activeDb);
        view()->share('activeEpkpDbLabel', $allowedDatabases[$activeDb] ?? $activeDb);
        view()->share('availableEpkpDatabases', $allowedDatabases);

        return $next($request);
    }

    /**
     * Dapatkan daftar database yang diizinkan secara dinamis.
     * Memanggil PasswordSyncService agar satu sumber kebenaran (single source of truth).
     *
     * @return array  ['dinkes_epkp2026' => 'EPKP Tahun 2026 (Terkini)', ...]
     */
    private function getAllowedDatabases(): array
    {
        try {
            return PasswordSyncService::getAllowedDatabasesWithLabels();
        } catch (\Exception $e) {
            // Fallback statis jika service gagal (misal DB belum connect)
            return [
                'dinkes_epkp2026' => 'EPKP Tahun 2026 (Terkini)',
                'dinkes_epkp2025' => 'EPKP Tahun 2025 (Arsip/Riwayat)',
            ];
        }
    }
}
