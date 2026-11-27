<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class SortirTest extends DuskTestCase
{
    /**
     * @group sortir-termurah
     * Test user dapat sortir produk termurah di halaman katalog.
     */
    public function test_user_can_sortir_product_termurah()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')

                ->clickLink('Catalog')
                ->assertSee('Barang Daur Ulang')
                ->scrollIntoView('#filterToggle')
                ->click('#filterToggle')
                ->pause(3000)

                ->select('sort', 'termurah')
                ->press('Apply')
                ->pause(1000)
                ->scrollIntoView('#filterToggle')
                ->pause(3000)
                ->assertSee('Kaca');
        });
    }

    /**
     * @group sortir-termahal
     * Test user dapat sortir produk termahal di halaman katalog.
     */
    public function test_user_can_sortir_product_termahal()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')

                ->clickLink('Catalog')
                ->assertSee('Barang Daur Ulang')
                ->scrollIntoView('#filterToggle')
                ->click('#filterToggle')
                ->pause(3000)

                ->select('sort', 'termahal') 
                ->press('Apply')
                ->pause(3000)
                ->scrollIntoView('#filterToggle')
                ->pause(5000)
                // Verifikasi produk setelah sortir termahal
                ->assertSee('Kaca')
                ->pause(2000); // Atau ganti sesuai produk yang paling mahal
        });
    }
   /**
     * @group sortir-AsampaiZ
     * Test user dapat sortir produk termahal di halaman katalog.
     */
    public function test_user_can_sortir_product_AsampaiZ()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')

                ->clickLink('Catalog')
                ->assertSee('Barang Daur Ulang')
                ->scrollIntoView('#filterToggle')
                ->click('#filterToggle')
                ->pause(6000)

                ->select('sort', 'az') 
                ->press('Apply')
                ->pause(5000)
                ->scrollIntoView('#filterToggle')
                ->pause(3000)
                // Verifikasi produk setelah sortir A-Z
                ->assertSee('Kaca')
                ->pause(2000);
        });
    }

   /**
     * @group sortir-ZsampaiA
     * Test user dapat sortir produk ZsampaiA di halaman katalog.
     */
    public function test_user_can_sortir_product_ZsampaiA()
    {
               $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')

                ->clickLink('Catalog')
                ->assertSee('Barang Daur Ulang')
                ->scrollIntoView('#filterToggle')
                ->click('#filterToggle')
                ->pause(8000)

                ->select('sort', 'za') 
                ->press('Apply')
                ->pause(8000)
                ->scrollIntoView('#filterToggle')
                ->pause(6000)
                // Verifikasi produk setelah sortir Z-A
                ->assertSee('Kaca')
                ->pause(2000);
        });
    }
    
    /**
     * @group sortir-error
     * Test user tidak dapat mensortir produk termahal ataupun termurah di halaman katalog.
     */

    public function test_user_cant_sortir_product()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')

                ->clickLink('Catalog')
                ->assertSee('Barang Daur Ulang')
                ->scrollIntoView('#filterToggle')
                ->click('#filterToggle')
                ->pause(2000)
                ->press('Apply')
                ->pause(1000)
                ->scrollIntoView('#filterToggle')
                ->pause(3000)
                // Verifikasi produk setelah sortir termahal
                ->assertSee('Kaca')
                ->pause(2000); // Atau ganti sesuai produk yang paling mahal
        });
    }
}