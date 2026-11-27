<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class RegisTest extends DuskTestCase
{
    /**
     * @group admin-regist
     *
     * Test user can regis account type admin.
     */
    public function test_admin_can_login_and_redirect_to_dashboard()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/register')
                    ->type('name', 'testadmin')
                    ->type('email', 'testadminnn@gmail.com')
                    ->type('password', '12345678')
                    ->type('password_confirmation', '12345678')
                    ->press('REGISTER')
                    ->pause(1000)
                    ->assertPathIs('/user/dashboard');
        });
    }

    /**
     * @group user-regist
     *
     * Test user can regis account type admin.
     */
    public function test_user_can_login_and_redirect_to_dashboard()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/register')
                    ->type('name', 'test')
                    ->type('email', 'test@gmail.com')
                    ->type('password', '12345678')
                    ->type('password_confirmation', '12345678')
                    ->press('REGISTER')
                    ->pause(1000)
                    ->assertPathIs('/user/dashboard');
        });
    }
}
