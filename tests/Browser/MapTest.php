<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class MapTest extends DuskTestCase
{
    /**
     * @group Map-Test
     *
     * Test user can see map route calculation.
     */
    public function test_map_route_calculation()
    {
        $this->browse(function (Browser $browser) {
            $user = User::where('email', 'admin@admin.com')->first();

            $browser->loginAs($user)
                    ->visit('/')
                    ->pause(1000)
                    ->type('input[placeholder="Masukkan alamat awal Anda (contoh: Alun-alun Bandung)"]', 'Telkom University')
                    ->press('Tampilkan Rute & Hitung Jarak')
                    ->pause(3000)
                    ->assertSee('Jarak') // pastikan teks ini benar-benar muncul di UI
                    ;
        });
    }
    

    /**
     * @group Map-Test
     *
     * Test user can see map route calculation.
     */
    public function test_map_route_exception_calculation()
    {
        $this->browse(function (Browser $browser) {
            $user = User::where('email', 'admin@admin.com')->first();

            $browser->loginAs($user)
                    ->visit('/')
                    ->pause(1000)
                    ->type('input[placeholder="Masukkan alamat awal Anda (contoh: Alun-alun Bandung)"]', 'sjvajunvaisnvianv')
                    ->press('Tampilkan Rute & Hitung Jarak')
                    ->pause(3000)
                    ->assertSee('Jarak') // pastikan teks ini benar-benar muncul di UI
                    ;
        });
    }


    
}
