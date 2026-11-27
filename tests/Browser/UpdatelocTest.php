<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class UpdatelocTest extends DuskTestCase
{
    /**
     * @group UpdatePengiriman-test
     */
    public function test_admin_can_update_pengiriman_status_and_location()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'admin@admin.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/admin/dashboard')
                ->clickLink('Recap Order')
                ->assertPathIs('/admin/orders/recap')
                ->pause(1000)
                ->waitFor('table', 5)
                ->with('table tbody tr:first-child', function ($row) use ($browser) {
                    $row->select('select[name="shipping_status"]', 'dikirim');
                })
                ->pause(1000) 
                ->with('table tbody tr:first-child', function ($row) {
                    $formId = $row->element('form[id^="form-"]')->getAttribute('id');
                    $row->type("form#{$formId} input[name='address']", 'Jalan Telkomunikasi No. 456')
                        ->press('Simpan Lokasi');
                })
                ->pause(2000)
                ->with('table tbody tr:first-child', function ($row) {
                    $row->assertSeeIn('div[id^="success-msg-"]', 'Lokasi berhasil diperbarui.');
                    $row->assertSeeIn('span[id^="saved-address-"]', 'Jalan Telkomunikasi No. 456');
                });
        });
    }

     /**
     * @group UpdatePengiriman-testexception
     */
    public function test_exepction_admin_can_update_pengiriman_status_and_location()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'admin@admin.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                ->assertPathIs('/admin/dashboard')
                ->clickLink('Recap Order')
                ->assertPathIs('/admin/orders/recap')
                ->pause(1000)
                ->waitFor('table', 5)
                ->with('table tbody tr:first-child', function ($row) use ($browser) {
                    $row->select('select[name="shipping_status"]', 'dikirim');
                })
                ->pause(1000) 
                ->with('table tbody tr:first-child', function ($row) {
                    $formId = $row->element('form[id^="form-"]')->getAttribute('id');
                    $row->type("form#{$formId} input[name='address']", ' ')
                        ->press('Simpan Lokasi');
                })
                ->assertSee('Lokasi Saat Ini:');
        });
    }

    
}
