<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class FaqTest extends DuskTestCase
{
    /**
     * @group faq-testinput
     * Test admin dapat menginput FAQ.
     */
    public function test_admin_can_input_faq()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'admin@admin.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/admin/dashboard')

                // Navigasi ke halaman daftar FAQ
                ->clickLink('Input FAQ')
                ->assertPathIs('/admin/inputfaq')

                // Klik tombol tambah FAQ
                ->clickLink('➕ Tambah FAQ')
                ->assertPathIs('/admin/faq/create')

                // Isi form dan submit
                ->type('question', 'Apa Itu Dalang?')
                ->type('answer', 'Dalang merupakan sebuah website daur ulang.')
                ->press('Simpan');
        });
    }

    /**
     * @group faq-testedit
     * Test admin dapat mengedit FAQ.
     */
    public function test_admin_can_edit_faq()
    {
    $this->browse(function (Browser $browser) {
        $browser->visit('/login')
            ->type('email', 'admin@admin.com')
            ->type('password', '12345678')
            ->press('LOG IN')
            ->pause(1000)
            ->assertPathIs('/admin/dashboard')

            ->clickLink('Input FAQ')
            ->assertPathIs('/admin/inputfaq')

            ->clickLink('✏')
            ->press('')

            // Ubah FAQnya
            ->type('question', 'Apa sih Dalang itu? ')
            ->type('answer', 'Dalang adalah platform pengelolaan daur ulang yang diperbarui.')
            ->press('Update');
    });
}

    

    /**
     * @group faq-testdelete
     * Test admin dapat menghapus FAQ.
     */
    public function test_admin_can_delete_faq()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'admin@admin.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/admin/dashboard')

                // Navigasi ke halaman daftar FAQ
                ->clickLink('Input FAQ')
                ->assertPathIs('/admin/inputfaq')

                // Hapus baris pertama (FAQ)

                ->press('🗑')                  
                ->acceptDialog('Yakin ingin menghapus FAQ ini?') 
                ->pause(1000);   
        });
    }
    /**
     * @group faq-testview
     * Test user dapat melihat FAQ.
     */
    public function test_user_faq()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')
                ->clickLink('FAQ')
                ->click('div.accordion-item:first-child button.accordion-button')
                ->assertSee('melalui website')
                ->pause(1000);
        });
    }

/**
     * @group faq-testnofaq
     * Test user dapat melihat FAQ.
     */
    public function test_user_Nofaq_()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/user/dashboard')
                ->clickLink('FAQ')

                ->pause(1000);
        });
    }
}