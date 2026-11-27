<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ArticleTest extends DuskTestCase
{
    /**
     * @group article-test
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
                    ->pause(2000)
                    ->assertPathIs('/admin/dashboard')
                    ->clickLink('Input Articles')
                    ->pause(2000)
                    ->clickLink('+ Tambah Artikel')
                    ->pause(2000)
                    ->type('#title', 'Skripsi')
                    ->type('#content', 'ini adalah isi artikel')
                    // ->attach('photo', base_path('tests/Browser/test-images/sendok.png'))
                    ->press('Simpan Artikel')
                    ->pause(2000) 
                    ->assertPathIs('/admin/inputarticles')
                    ->assertSee('Artikel berhasil dibuat');
        });
    }
    /**
     * @group article-edit
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_admin_can_edit()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(2000) 
                    ->assertPathIs('/admin/dashboard')
                    ->clickLink('Input Articles')
                    ->pause(2000)
                    ->clickLink('Edit')
                    ->assertPathIs('/admin/articles/13/edit')
                    ->waitFor('#title', 20)
                    ->clear('#content')
                    ->type('#content', 'nasi') 
                    ->press('Perbarui Artikel')
                    ->pause(2000)
                    ->assertPathIs('/admin/inputarticles');             
        });
    }

    /**
     * @group article-delete
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_admin_can_HapusInputArticle()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000) // Pause for login to complete
                    ->assertPathIs('/admin/dashboard')
                    ->clickLink('Input Articles')
                    ->assertPathIs('/admin/inputarticles')
                    ->pause(1000) // Ensure page has loaded
                    ->waitForText('Hapus', 10) // Wait for the text 'Hapus' to appear
                    ->press('Hapus');
        });
    }

    /**
     * @group article-view
     *
     * Test user can login and redirected to admin dashboard.
     */
    public function test_admin_can_ViewUser()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'admin@admin.com')
                    ->type('password', '12345678')
                    ->press('LOG IN')
                    ->pause(1000) // Pause for login to complete
                    ->assertPathIs('/user/dashboard')
                    ->clickLink('Articles')
                    ->assertPathIs('/articles')
                    ->pause(1000) // Ensure page has loaded
                    ->clickLink('Selengkapnya')
                    ->assertPathIs('/articles/7')
                    ->assertSee('nasi')
                    ;
        });
    }
}
