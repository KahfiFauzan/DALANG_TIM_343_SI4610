<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class FavoriteTest extends DuskTestCase
{
      /**
     * @group fav-add
     * Test user dapat menambahkan Favorite produk.
     */
    public function test_user_can_add_favorite()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', '1@gmail.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')

                ->clickLink('Catalog')
                ->assertSee('Barang Daur Ulang')
                ->clickLink('🛒 Beli Sekarang')
                ->pause(500)

                ->assertSee('💚') 
                ->press('Favorit')
                ->pause(1000)

                
                ->assertSee('⭐ Favorit Saya'); 
        });
    }

    /**
     * @group fav-delete
     * Test user dapat menghapus Favorite Produk.
     */
    public function test_user_can_delete_favorite()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', '1@gmail.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')

                ->clickLink('Catalog')
                ->assertSee('Barang Daur Ulang')

                ->clickLink('🛒 Beli Sekarang')
                ->pause(500)

                ->assertSee('💚') 
                ->press('Favorit')
                ->pause(1000)

                
                ->assertSee('⭐ Favorit Saya')
                ->press('🗑️ Hapus Favorit')
                ->acceptDialog() 

                ->pause(1000)
                ->assertDontSee('Botol Bekas')
                ->pause(3000);

                
        });
    }
    /**
     * @group fav-error
     * Test user dapat menghapus Favorite Produk.
     */
    public function test_user_error_can_add_duplicate_favorite()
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

                ->clickLink('🛒 Beli Sekarang')
                ->pause(500)

                ->assertSee('💚') 
                ->press('Favorit')
                ->pause(1000)
                
                ->press('user')
                ->pause(7000)
                ->clickLink('Favorite')
                ->assertSee('⭐ Favorit Saya')
                ->pause(3000);
            


                


        });
    }
}