<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ContactUsTest extends DuskTestCase
{
    /**
     * @group Contact-test
     *
     * Test can kirim pesan
     */
    public function test_can_Kirimpesan()
{
    $this->browse(function (Browser $browser) {
        $browser->visit('/contact')
                ->type('nama', 'Apiscui')
                ->type('email', 'admin@admin.com')
                ->type('pesan', 'Bagaiman Cara Update')
                ->press('Kirim Pesan')
                ->waitForText('Pesan berhasil dikirim', 5)
                ->assertSee('Pesan berhasil dikirim');
    });
}


    /**
     * @group adminContact-test
     *
     * Test can melihat pesan
     */
    public function test_admin_can_login_and_redirect_to_dashboard_view_Pesan()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000)
                    ->assertPathIs('/admin/dashboard')
                    ->assertSee('Admin'); // nama atau elemen yang muncul di dashboard
        });
    }
}
