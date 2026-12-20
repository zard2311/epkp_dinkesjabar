<?php

namespace App\Console\Commands;

use App\Admins;
use Illuminate\Console\Command;

/**
 * Reset password admin lewat CLI (berguna saat DB lokal tidak sama dengan dump SQL).
 */
class AdminResetPassword extends Command
{
    protected $signature = 'admin:reset-password {email} {password : Plain password (minimal 6 karakter)}';

    protected $description = 'Set ulang password admin, aktifkan status, dan restore jika soft-deleted.';

    public function handle()
    {
        $email = trim($this->argument('email'));
        $password = (string) $this->argument('password');

        if (strlen($password) < 6) {
            $this->error('Password minimal 6 karakter (sama seperti validasi form login).');

            return 1;
        }

        $admin = Admins::withTrashed()->where('email', $email)->first();

        if (!$admin) {
            $this->error("Tidak ada admin dengan email persis: {$email}");
            $this->line('Pastikan email sama persis dengan di tabel `admins` (huruf besar/kecil ikut).');
            $needle = strstr($email, '@', true) ?: $email;
            $needle = str_replace(['%', '_'], ['\\%', '\\_'], $needle);
            $hints = Admins::withTrashed()
                ->where('email', 'like', '%'.$needle.'%')
                ->orderBy('id')
                ->limit(15)
                ->get(['id', 'email', 'status', 'deleted_at']);

            if ($hints->count() > 0) {
                $this->warn('Baris yang mirip (cek typo / spasi):');
                foreach ($hints as $r) {
                    $this->line(sprintf(
                        '  id=%s | %s | status=%s | deleted_at=%s',
                        $r->id,
                        $r->email,
                        $r->status,
                        $r->deleted_at ? $r->deleted_at : 'NULL'
                    ));
                }
            }

            return 1;
        }

        $admin->password = bcrypt($password);
        $admin->status = 1;
        if ($admin->trashed()) {
            $admin->restore();
        }
        $admin->save();

        $this->info("Selesai. Login dengan email \"{$email}\" dan password yang baru Anda set.");

        return 0;
    }
}
