<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class MidtransTest extends DuskTestCase
{
    /**
     * A Dusk test example.
     *
     * @group Midtrans-test
     *
     * Test user can login and redirectd to admin dashboard.
     */

        public function test_admin_can_ViewCatalog()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'user@user.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000)
                    ->assertPathIs('/user/dashboard')
                    ->clickLink('Catalog')
                    ->pause(2000)
                    ->clickLink('🛒 Beli Sekarang')
                    ->pause(2000)

                    // Tunggu dan isi jumlah dengan selector aman
                    ->waitFor('input[type=number]')
                    ->type('input[type=number]', '2')
                    ->pause(500)

                    ->press('Beli Sekarang')
                    ->pause(2000)
                    ->press('Bayar Sekarang')
                     ->pause(3000);
        });
    }
}