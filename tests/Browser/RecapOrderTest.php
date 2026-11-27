<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RecapOrderTest extends DuskTestCase
{
    /**
     * @group recap-order-pdf
     *
     * Test can kirim pesan
     */
    public function test_recap_order_pdf()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'admin@admin.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                // Navigasi ke halaman daftar FAQ
                ->clickLink('Recap Order')
                ->pause(1000)
                // Hapus baris pertama (FAQ)
                ->clickLink('Export PDF')
                ->pause(1000);   
        });
    }


    /**
     * @group recap-order-excel
     *
     * Test can kirim pesan
     */
    public function test_recap_order_excel()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'admin@admin.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->pause(1000)
                // Navigasi ke halaman daftar FAQ
                ->clickLink('Recap Order')
                ->pause(1000)
                // Hapus baris pertama (FAQ)
                ->clickLink('Export Excel')
                ->pause(1000);   
        });
    }    
}