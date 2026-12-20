<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__ . '/../bootstrap/app.php';

        // Wajib saat menjalankan browser tests: pakai .env.dusk.local (DB epkp_dusk, APP_URL localhost).
        if (file_exists(__DIR__ . '/../.env.dusk.local')) {
            $app->loadEnvironmentFrom('.env.dusk.local');
        }

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
