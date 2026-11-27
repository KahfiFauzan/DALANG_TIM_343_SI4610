<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Order;

class RatingTest extends DuskTestCase
{
    /**
     * @group submitrating-test
     *
     * Test can user submit rating
     */
    public function test_can_submitrating()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'user@user.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000)
                    ->visit('/orders')
                    ->assertSee('Daftar Order')
                    ->clickLink('Lihat Detail Transaksi')
                    ->pause(3000)
                    ->assertSee('Berikan Rating dan Review')
                    ->click('#star5')
                    ->type('review', 'Produk sangat bagus dan sesuai dengan deskripsi')
                    ->press('Kirim Rating')
                    ->pause(3000)
                    ->assertSee('Rating dan review Anda telah berhasil disimpan')
                    ->assertPresent('.alert-success')
                    ->screenshot('after-rating-submit');
        });
    }

    /**
     * @group adminRating-test
     *
     * Test can admin dapat melihat rating
     */
    public function test_admin_can_login_and_redirect_to_dashboard_view_Rating()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000)
                    ->assertPathIs('/admin/dashboard')
                    ->assertSee('user1') // nama atau elemen yang muncul di dashboard
                    ->pause(2000);
        });
    }

    /**
     * Test Rating tidak bisa dilanjutkan jika bintang tidak dipilih
     *
     * @group ratingkosong-test
     */
    public function test_cannot_submit_rating_without_star()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'user@user.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000)
                    ->visit('/orders')
                    ->assertSee('Daftar Order')
                    ->clickLink('Lihat Detail Transaksi')
                    ->pause(2000)
                    ->assertSee('Berikan Rating dan Review')
                    ->press('Kirim Rating')
                    ->pause(1000)
                    ->assertPresent('input[name="rating"][required]')  // Cek keberadaan input rating yang required
                    ->assertSee('Rating (1-5)')
                    ->pause(1000);
        });
    }
}