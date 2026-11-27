<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginTest extends DuskTestCase
{
    /**
     * @group admin-login
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_admin_can_login_and_redirect_to_dashboard()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000)
                    ->assertPathIs('/admin/dashboard');
        });
    }

    /**
     * @group user-login
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_user_can_login_and_redirect_to_dashboard()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'user@user.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000)
                    ->assertPathIs('/user/dashboard');
        });
    }
}
