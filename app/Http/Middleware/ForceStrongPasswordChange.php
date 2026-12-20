<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForceStrongPasswordChange
{
    /**
     * Handle an incoming request.
     *
     * Jika user login menggunakan password lama yang belum memenuhi
     * kebijakan kata sandi baru (StrongPasswordRule), paksa redirect
     * ke halaman profil untuk mengganti kata sandi terlebih dahulu.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('admin')->check() && session('force_password_change') === true) {
            $allowedRoutes = [
                'admin.profile',
                'admin.profile_password',
                'admin.logout',
            ];

            $currentRoute = $request->route() ? $request->route()->getName() : null;

            if (!in_array($currentRoute, $allowedRoutes, true)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Anda wajib mengganti kata sandi Anda sesuai kebijakan keamanan terbaru terlebih dahulu.',
                    ], 403);
                }

                alert()->warning(
                    'Wajib Ganti Kata Sandi',
                    'Kata sandi Anda belum memenuhi kebijakan keamanan terbaru (minimal 12 karakter, huruf kapital, nonkapital, angka, dan karakter spesial). Silakan perbarui kata sandi Anda terlebih dahulu.'
                );

                return redirect()->route('admin.profile');
            }
        }

        return $next($request);
    }
}
