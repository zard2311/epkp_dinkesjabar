<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    /**
     * Handle an incoming request and add security headers.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Mencegah Clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Mencegah MIME type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Membatasi informasi Referrer yang dikirim ke pihak ketiga
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Aktifkan proteksi XSS bawaan browser (legacy)
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Paksa HTTPS (HSTS) — aktifkan hanya jika sudah full HTTPS
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        // Batasi fitur browser yang dapat diakses halaman
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        return $response;
    }
}
