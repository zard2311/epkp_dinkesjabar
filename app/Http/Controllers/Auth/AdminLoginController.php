<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Rules\StrongPasswordRule;
use App\Services\PasswordSyncService;

class AdminLoginController extends Controller
{
    public function __construct()
    {
      $this->middleware('guest:admin', ['except' => ['logout', 'switchDatabase']]);
    }

    public function showLoginForm()
    {
      return view('admin.auth.login');
    }

    public function login(Request $request)
    {
      // Dapatkan daftar database yang tersedia secara dinamis
      $allowedDbs    = PasswordSyncService::getAvailableDatabases();
      $allowedDbsStr = implode(',', $allowedDbs);

      // Validate the form data
      $this->validate($request, [
        'email'           => 'required|email',
        'password'        => 'required|min:6',
        'target_database' => 'nullable|string|in:' . $allowedDbsStr,
      ]);

      // Set and save selected database — default ke database terbaru
      $defaultDb = !empty($allowedDbs) ? end($allowedDbs) : 'dinkes_epkp2026';
      $targetDb  = $request->input('target_database', $defaultDb);

      if (in_array($targetDb, $allowedDbs)) {
          session(['active_epkp_db' => $targetDb]);
          Config::set('database.connections.mysql.database', $targetDb);
          DB::purge('mysql');
          DB::reconnect('mysql');
      }

      $email = trim((string) $request->email);

      // Attempt to log the user in
      if (Auth::guard('admin')->attempt(['email' => $email, 'password' => $request->password], $request->filled('remember'))) {
        $request->session()->regenerate();
        session(['auth_admin_email' => $email]);
        if (auth('admin')->user()->status == 1) {
          // Cek apakah password yang digunakan saat login memenuhi kebijakan kata sandi baru
          if (!(new StrongPasswordRule())->passes('password', $request->password)) {
            session(['force_password_change' => true]);
            alert()->warning(
              'Wajib Ganti Kata Sandi',
              'Kata sandi Anda belum memenuhi kebijakan keamanan terbaru (minimal 12 karakter, huruf kapital, nonkapital, angka, dan karakter spesial). Silakan ganti kata sandi Anda terlebih dahulu.'
            );
            return redirect()->route('admin.profile');
          }

          session()->forget('force_password_change');

          // PTSP users only have access to Perizinan, redirect them there
          if (auth('admin')->user()->hasRole('PTSP')) {
            return redirect()->to(route('admin.main.perizinan.index'));
          }
          return redirect()->route('admin.main.assessment.index');
        } else {
          Auth::guard('admin')->logout();
          alert()->error('Hubungi Admin Pusat', 'Akun anda telah diblokir!');
          return redirect()->back()->withInput($request->only('email', 'remember', 'target_database'));
        }
      }

      return redirect()->back()->withInput($request->only('email', 'remember', 'target_database'))->with('error-google', 'Email atau password anda salah pada database yang dipilih!');
    }

    public function switchDatabase(Request $request)
    {
        $db      = $request->input('db');
        $allowed = PasswordSyncService::getAllowedDatabasesWithLabels();

        if (array_key_exists($db, $allowed)) {
            // Ambil email user sebelum beralih
            $email = session('auth_admin_email');
            if (empty($email) && Auth::guard('admin')->check()) {
                $email = Auth::guard('admin')->user()->email;
            }

            session(['active_epkp_db' => $db]);
            Config::set('database.connections.mysql.database', $db);
            DB::purge('mysql');
            DB::reconnect('mysql');

            // Sinkronkan akun login di database target berdasarkan email (case-insensitive)
            if (!empty($email)) {
                $cleanEmail  = strtolower(trim((string) $email));
                $matchedUser = \App\Admins::whereRaw('LOWER(TRIM(email)) = ?', [$cleanEmail])->first();

                if ($matchedUser) {
                    $request->session()->regenerate();
                    Auth::guard('admin')->setUser($matchedUser);
                    session([Auth::guard('admin')->getName() => $matchedUser->getKey()]);
                    session(['auth_admin_email' => $matchedUser->email]);
                    app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
                }
            }

            alert()->success('Database Diubah', 'Berhasil beralih ke ' . $allowed[$db]);
        }

        return redirect()->route('admin.main.assessment.index');
    }

    public function logout(Request $request)
    {
        session()->forget('auth_admin_email');
        session()->forget('force_password_change');
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
