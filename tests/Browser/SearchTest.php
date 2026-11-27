<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class SearchTest extends DuskTestCase
{
    /**
     * @group user-search
     *
     * Test user can login and search in catalog.
     */
    public function test_user_can_login_and_search_in_catalog()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'user@user.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(2000)
                    ->clickLink('Catalog')
                    ->pause(2000)
                    ->type('search', 'Kaca') 
                    ->waitForText('Kaca', 5) 
                    ->assertSee('Kaca');     
        });
    }
    /**
     * @group user-cantsearch
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_user_cant_login_and_cantsearch_in_catalog()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
            ->type('email', 'user@user.com')
            ->type('password', '12345678')
            ->press('LOG IN')
            ->pause(2000)
            ->clickLink('Catalog')
            ->pause(2000)
            ->type('input[name="search"]', 'buku')
            ->keys('input[name="search"]', '{enter}')
            ->waitForText('Tidak ada barang dalam katalog saat ini.', 5)
            ->assertSee('Tidak ada barang dalam katalog saat ini.'); 
        });
    }
    
    /**
     * A Dusk test example.
     *
     * @group User-removeall
     *
     * Test user can login and redirected to admin dashboard.
     */

    public function test_user_can_RemoveAll()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'user@user.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(2000)
                    ->clickLink('Catalog')
                    ->pause(2000)
                    ->type('input[name="search"]', 'buku')
                    ->keys('input[name="search"]', '{enter}')
                    ->waitForText('Tidak ada barang dalam katalog saat ini.', 5)
                    ->assertSee('Tidak ada barang dalam katalog saat ini.')
                    ->pause(1000)
                    ->press('Hapus Semua Riwayat')
                    ->pause(2000); 

        });
    }
}