<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        switch ($guard) {
            case 'admin':
              if (Auth::guard($guard)->check()) {
                if(Auth::guard($guard)->user()->hasRole('PTSP')) {
                  return redirect()->route('admin.main.perizinan.index');
                }
                return redirect()->route('admin.main.assessment.index');
              }
             
            default:
              if (Auth::guard($guard)->check()) {
                  return redirect('/dashboard');
              }
              break;
          }

        return $next($request);
    }
}
