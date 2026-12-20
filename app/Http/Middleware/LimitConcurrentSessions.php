<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class LimitConcurrentSessions
{
    /**
     * Maksimal perangkat/sesi yang diizinkan untuk satu akun
     */
    protected $maxSessions = 2;

    public function handle(Request $request, Closure $next)
    {
        // Cek tipe user yang sedang login (admin atau web/users)
        $guard = Auth::guard('admin')->check() ? 'admin' : (Auth::guard('web')->check() ? 'web' : null);
        
        if ($guard) {
            $user = Auth::guard($guard)->user();
            $sessionId = $request->session()->getId();
            
            // Kunci unik untuk cache list sesi dari user ini
            $cacheKey = 'user_sessions_list_' . $guard . '_' . $user->id;
            
            // Ambil daftar sesi (Session ID) yang aktif
            $sessions = Cache::get($cacheKey, []);
            
            // Pindahkan sesi saat ini ke paling belakang agar dianggap paling baru/aktif
            $sessions = array_diff($sessions, [$sessionId]);
            $sessions[] = $sessionId;
            
            // Jika jumlah sesi melebihi batas (misal 2), hapus yang paling lama (paling awal)
            while (count($sessions) > $this->maxSessions) {
                $oldestSessionId = array_shift($sessions);
                
                // Menghancurkan session terlama (membuat perangkat tersebut ter-logout)
                $request->session()->getHandler()->destroy($oldestSessionId);
            }
            
            // Simpan kembali ke cache selama 24 jam (atau sesuaikan dengan lifetime session)
            Cache::put($cacheKey, $sessions, now()->addHours(24));
        }

        return $next($request);
    }
}
