<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CatalogTest extends DuskTestCase

//Normal Test
{
    /**
     * A Dusk test example.
     *
     * @group InputCatalog-test
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_admin_can_InputCatalog()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000) // pause untuk memastikan login berhasil
                    ->assertPathIs('/admin/dashboard')
                    ->clickLink('Input Catalog')
                    ->assertPathIs('/admin/inputcatalog')
                    ->clickLink('Tambah Barang Baru')
                    ->assertPathIs('/admin/inputcatalog/create')
                    ->waitFor('#nama', 5)
                    ->keys('#nama', 'Kaca')
                    ->keys('#deskripsi', 'Terbuat dari sendok plastik')
                    ->keys('#harga', '25000')
                    ->attach('#gambar', __DIR__.'/files/kaca.jpg')
                    ->press('Simpan Menu')
                    ->waitForLocation('/admin/inputcatalog', 5) 
                    ->assertPathIs('/admin/inputcatalog'); 
        });
    }

    /**
     * A Dusk test example.
     *
     * @group EditCatalog-test
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_admin_can_EditInputCatalog()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN') 
                    ->assertPathIs('/admin/dashboard')
                    ->pause(1500)
                    ->clickLink('Input Catalog')
                    ->assertPathIs('/admin/inputcatalog')
                    ->clickLink('Edit')
                    ->assertPathIs('/admin/inputcatalog/31/edit')
                    ->waitFor('#nama', 20)
                    ->clear('#deskripsi')
                    ->keys('#deskripsi', 'Terbuat dari sendok plastik')
                    ->attach('#gambar', __DIR__.'/files/kaca.jpg')
                    ->pause(1000)
                    ->press('Simpan Perubahan')
                    ->assertPathIs('/admin/inputcatalog'); 
        });
    }

    /**
     * A Dusk test example.
     *
     * @group HapusCatalog-test
     *
     * Test user can login and redirected to admin dashboard.
     */

    public function test_admin_can_HapusInputCatalog()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000) 
                    ->assertPathIs('/admin/dashboard')
                    ->clickLink('Input Catalog')
                    ->assertPathIs('/admin/inputcatalog')
                    ->pause(1000) 
                    ->press('Hapus')
                    ->pause(2000);
        });
    }

    /**
     * A Dusk test example.
     *
     * @group ViewUser-test
     *
     * Test user can login and redirected to admin dashboard.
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
                    ->assertPathIs('/catalog')
                    ->pause(2000)
                    ->assertSee('Kaca')
                    ->clickLink('Input Catalog')
                    ;

        });
    }

//Exepction Test
    /**
         * A Dusk test example.
         *
         * @group field-test
         *
         * Test user can login and redirected to admin dashboard.
         */
        public function test_admin_canno_fielf()
        {
            $this->browse(function (Browser $browser) {
                $browser->visit('/login')
                        ->type('email', 'admin@admin.com')
                        ->type('password', '12345678')
                        ->press('LOG IN')
                        ->pause(1000) // pause untuk memastikan login berhasil
                        ->assertPathIs('/admin/dashboard')
                        ->clickLink('Input Catalog')
                        ->assertPathIs('/admin/inputcatalog')
                        ->clickLink('Tambah Barang Baru')
                        ->assertPathIs('/admin/inputcatalog/create')
                        ->press('Simpan Menu')
                        ->pause(2000)
                        ->assertPathIs('/admin/inputcatalog/create');
            });
        }
    }
