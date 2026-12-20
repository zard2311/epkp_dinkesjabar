<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = null;
        $table = null;

        if (\Illuminate\Support\Facades\Auth::guard('admin')->check()) {
            $user = \Illuminate\Support\Facades\Auth::guard('admin')->user();
            $table = 'admins';
        } elseif (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
            $user = \Illuminate\Support\Facades\Auth::guard('web')->user();
            $table = 'users';
        }

        if ($user && $table) {
            $activity = null;
            if ($request->is('*assessment*') || $request->is('*performance*') || $request->is('*management*') || $request->is('*report*')) {
                $activity = 'epkp';
            } elseif ($request->is('*perizinan*')) {
                $activity = 'perizinan';
            } else {
                $activity = 'other';
            }

            try {
                // Save current activity to Cache for 15 minutes
                \Illuminate\Support\Facades\Cache::put('user_activity_' . $table . '_' . $user->id, $activity, now()->addMinutes(15));
                
                // Update user activity without triggering events to prevent infinite loops or updated_at changes
                \Illuminate\Support\Facades\DB::table($table)
                    ->where('id', $user->id)
                    ->update([
                        'last_activity' => now()
                    ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("TrackUserActivity Error: " . $e->getMessage());
            }
        }

        return $next($request);
    }
}
