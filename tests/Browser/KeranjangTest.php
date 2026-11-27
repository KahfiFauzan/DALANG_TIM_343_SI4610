<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class KeranjangTest extends DuskTestCase
{
    /**
     * @group UserKeranjang
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_user_can_masuk_keranjang()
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
                    ->clickLink('Beli Sekarang')
                    ->pause(1000)

                    // Ganti nilai jumlah jadi 2 menggunakan JavaScript
                    ->script("document.querySelector('input[name=jumlah]').value = 2;");

                    // Lanjut tekan tombol submit
            $browser->waitFor('form button[type=submit]')
                    ->assertVisible('form button[type=submit]')
                    ->press('Masukkan ke Keranjang')
                    ->pause(5000);
        });
    }


    /**
     * @group ExecptionKeranjang
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_user_cannot_masuk_keranjang()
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
                    ->clickLink('Beli Sekarang')
                    ->pause(1000)
                    ->assertVisible('form button[type=submit]')
                    ->press('Masukkan ke Keranjang')
                    ->pause(1000)
                    ->assertPathIs('/cart')
                    ->pause(2000)
                    ->type('jumlah', -1)
                    ->press('Update')
                    ->assertSee(1);
        });
    }
}
