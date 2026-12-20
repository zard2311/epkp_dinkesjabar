<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;

class LoginTest extends DuskTestCase
{
    /**
     * Test login as Puskesmas role.
     *
     * @return void
     */
    public function test_login_as_puskesmas()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/logout')
                    ->visit('/admin/login')
                    ->type('email', 'PUSKESMASTEST@gmail.com')
                    ->type('password', 'password')
                    ->press('Sign in')
                    ->waitForLocation('/admin/main/assessment')
                    ->assertPathIs('/admin/main/assessment')
                    ->assertSee('Dashboard Puskesmas')
                    ->assertSee('Perizinan Puskesmas');
        });
    }

    /**
     * Test login as Dinkes Kab/Kota role.
     *
     * @return void
     */
    public function test_login_as_kabkota()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/logout')
                    ->visit('/admin/login')
                    ->type('email', 'farmasikabupatenbekasi@gmail.com')
                    ->type('password', 'password')
                    ->press('Sign in')
                    ->waitForLocation('/admin/main/assessment')
                    ->assertPathIs('/admin/main/assessment')
                    ->assertSee('Dashboard Kab/Kota')
                    ->assertSee('Perizinan Puskesmas');
        });
    }

    /**
     * Test login as Dinkes Provinsi (SuperAdmin) role.
     *
     * @return void
     */
    public function test_login_as_provinsi()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/logout')
                    ->visit('/admin/login')
                    ->type('email', 'DINKESPROV@gmail.com')
                    ->type('password', 'password')
                    ->press('Sign in')
                    ->waitForLocation('/admin/main/assessment')
                    ->assertPathIs('/admin/main/assessment')
                    ->assertSee('Dashboard')
                    ->assertSee('Dashboard Kab/Kota')
                    ->assertSee('Perizinan Puskesmas');
        });
    }

    /**
     * Test login as DPMPTSP (PTSP) role.
     *
     * @return void
     */
    public function test_login_as_ptsp()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/logout')
                    ->visit('/admin/login')
                    ->type('email', 'ptsp@gmail.com')
                    ->type('password', 'password')
                    ->press('Sign in')
                    ->waitForLocation('/admin/main/perizinan')
                    ->assertPathIs('/admin/main/perizinan')
                    ->assertSee('Perizinan Puskesmas')
                    ->assertDontSee('Dashboard Puskesmas');
        });
    }

    /**
     * Test login with incorrect password (Negative).
     *
     * @return void
     */
    public function test_login_with_incorrect_password()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/logout')
                    ->visit('/admin/login')
                    ->type('email', 'PUSKESMASTEST@gmail.com')
                    ->type('password', 'wrongpassword')
                    ->press('Sign in')
                    ->waitForText('Email atau password anda salah!')
                    ->assertPathIs('/admin/login')
                    ->assertSee('Email atau password anda salah!');
        });
    }

    /**
     * Test login with blank fields (Negative).
     *
     * @return void
     */
    public function test_login_with_blank_fields()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/logout')
                    ->visit('/admin/login')
                    ->type('email', '')
                    ->type('password', '')
                    ->press('Sign in')
                    ->pause(1000) // Small pause since HTML5 validation blocks submission
                    ->assertPathIs('/admin/login');
        });
    }

    /**
     * Test login with unregistered email (Negative).
     *
     * @return void
     */
    public function test_login_unregistered_email()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/logout')
                    ->visit('/admin/login')
                    ->type('email', 'nonexistent@gmail.com')
                    ->type('password', 'password')
                    ->press('Sign in')
                    ->waitForText('Email atau password anda salah!')
                    ->assertPathIs('/admin/login')
                    ->assertSee('Email atau password anda salah!');
        });
    }
}
