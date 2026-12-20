<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Laravel\Dusk\TestCase as BaseTestCase;
use App\Admins;
use Illuminate\Support\Facades\Crypt;
use Laravel\Dusk\TestCase as BaseTestCase;
use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Laravel\Dusk\Browser;

abstract class DuskTestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Prepare for Dusk test execution.
     *
     * @beforeClass
     * @return void
     */
    public static function prepare()
    {
        static::startChromeDriver();
    }

    /**
     * Create the RemoteWebDriver instance.
     *
     * @return \Facebook\WebDriver\Remote\RemoteWebDriver
    protected function setUp(): void
    {
        parent::setUp();
        $this->guardDuskDatabaseIsolation();
        static::assertDuskServerReachable();
        static::assertDuskServerAppKeyCompatible();
    }

    /**
     * Pastikan Dusk tidak menulis ke database development utama.
     *
     * @return void
     */
    protected function guardDuskDatabaseIsolation()
    {
        if (config('dusk.allow_shared_database', false)) {
            return;
        }

        $database = config('database.connections.mysql.database');
        $suffix = (string) config('dusk.required_database_suffix', '_dusk');

        if ($suffix !== '' && stripos((string) $database, $suffix) === false) {
            $this->fail(
                "Dusk memakai database [{$database}] — harus database terpisah (contoh: epkp_dusk).\n"
                . "1. Set DB_DATABASE=epkp_dusk di .env.dusk.local\n"
                . "2. php artisan dusk:prepare-database\n"
                . "3. php artisan serve --host=127.0.0.1 --port=8000 --env=dusk.local\n"
                . "Darurat saja: DUSK_ALLOW_SHARED_DB=true di .env.dusk.local"
            );
        }
    }

    public static function prepare()
    {
        $driver = getenv('DUSK_CHROMEDRIVER_PATH') ?: dirname(__DIR__) . '/storage/chromedriver/chromedriver-win64/chromedriver.exe';
        $driver = realpath($driver) ?: $driver;

        if (is_file($driver)) {
            static::useChromedriver($driver);
        }

        static::startChromeDriver(['--port=9515']);
        usleep(500000);
    }

    public static function setUpBeforeClass()
    {
        static::prepare();

        parent::setUpBeforeClass();
    }

    /**
     * @return string
     */
    protected function baseUrl()
    {
        return rtrim(config('dusk.app_url'), '/');
    }

    /**
     * Pastikan server Dusk merespons sebelum browser test (fail fast).
     *
     * @return void
     */
    protected static function assertDuskServerReachable()
    {
        $url = rtrim(config('dusk.app_url', 'http://127.0.0.1:8000'), '/');
        $ctx = stream_context_create(['http' => ['timeout' => 3, 'ignore_errors' => true]]);
        $result = @file_get_contents($url, false, $ctx);

        if ($result === false) {
            static::fail(
                "Server Dusk tidak dapat dijangkau di [{$url}].\n"
                . "Jalankan di terminal terpisah:\n"
                . "  php artisan serve --host=127.0.0.1 --port=8000\n"
                . "Lalu ulangi: php artisan dusk --filter=GroupI"
            );
        }
    }

    /**
     * Pastikan server memakai APP_KEY yang sama dengan proses Dusk (hindari DecryptException MAC invalid).
     *
     * @return void
     */
    protected static function assertDuskServerAppKeyCompatible()
    {
        $baseUrl = rtrim(config('dusk.app_url', 'http://127.0.0.1:8000'), '/');
        $encryptedId = Crypt::encryptString('5633');
        $url = $baseUrl . '/admin/main/assessment/report/' . $encryptedId;

        $ctx = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $ctx);

        if ($body !== false && stripos($body, 'The MAC is invalid') !== false) {
            static::fail(
                "APP_KEY server tidak cocok dengan Dusk (DecryptException: MAC invalid).\n"
                . "Pastikan APP_KEY di .env.dusk.local SAMA dengan .env, lalu restart:\n"
                . "  php artisan serve --host=127.0.0.1 --port=8000\n"
                . "Atau jalankan serve dengan env yang sama: --env=dusk.local"
            );
        }
    }

    /**
     * Buka halaman Report sebagai SuperAdmin; tunggu judul lalu baris rekomendasi.
     *
     * @param Browser $browser
     * @param int $assessmentId
     * @return Browser
     */
    protected function visitReportAsSuperAdmin(Browser $browser, $assessmentId)
    {
        $browser = $this->actingAsSuperAdmin($browser)
            ->visit($this->reportPath($assessmentId));

        try {
            $browser->waitForText('LAPORAN PENILAIAN KINERJA', 30);
        } catch (\Facebook\WebDriver\Exception\TimeOutException $e) {
            $browser->screenshot('dusk-report-page-timeout-' . $assessmentId);
            static::fail(
                'Halaman report tidak terbuka (timeout 30s). '
                . 'Pastikan server memakai --env=dusk.local (APP_KEY harus sama dengan Dusk). '
                . 'URL: ' . $this->baseUrl() . $this->reportPath($assessmentId)
            );
        }

        $browser->waitFor('.rec-row', 30);

        return $browser;
    }

    /**
     * @return RemoteWebDriver
     */
    protected function driver()
    {
        $options = (new ChromeOptions)->addArguments([
            '--disable-gpu',
            '--headless',
            '--window-size=1920,1080',
        ]);

        return RemoteWebDriver::create(
            'http://127.0.0.1:9515', DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
            '--window-size=1920,1080',
            // Hapus --headless jika ingin melihat browser saat debug
            '--headless',
        ]);

        return RemoteWebDriver::create(
            'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY,
                $options
            )
        );
    }

    /**
     * Login sebagai SuperAdmin via session (tanpa form login).
     *
     * @param Browser $browser
     * @return Browser
     */
    protected function actingAsSuperAdmin(Browser $browser)
    {
        $user = Admins::findOrFail(config('dusk.superadmin_id'));

        return $browser->loginAs($user, 'admin');
    }

    /**
     * Login sebagai Puskesmas via session.
     *
     * @param Browser $browser
     * @return Browser
     */
    protected function actingAsPuskesmas(Browser $browser)
    {
        $user = Admins::findOrFail(config('dusk.puskesmas_admin_id'));

        return $browser->loginAs($user, 'admin');
    }

    /**
     * Path halaman Report untuk assessment ID tertentu.
     *
     * @param int $assessmentId
     * @return string
     */
    protected function reportPath($assessmentId)
    {
        return '/admin/main/assessment/report/' . Crypt::encryptString((string) $assessmentId);
    }

    /**
     * Path halaman cetak PDF untuk assessment ID tertentu.
     *
     * @param int $assessmentId
     * @return string
     */
    protected function reportDownloadPath($assessmentId)
    {
        return '/admin/main/assessment/report-download/' . Crypt::encryptString((string) $assessmentId);
    }

    /**
     * Path unduh Word untuk assessment ID tertentu.
     *
     * @param int $assessmentId
     * @return string
     */
    protected function reportWordPath($assessmentId)
    {
        return '/admin/main/assessment/report-word/' . Crypt::encryptString((string) $assessmentId);
    }

    /**
     * Path halaman Input Penilaian (performance) untuk part sub-assessment.
     *
     * @param int $partId
     * @return string
     */
    protected function performancePath($partId)
    {
        return '/admin/main/performance/' . Crypt::encryptString((string) $partId);
    }
}
