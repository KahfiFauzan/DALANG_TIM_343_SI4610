<?php

namespace Tests\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class EchangeTest extends DuskTestCase
{
    /**
     * @group echange
     */
    public function testExample(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->visit('/exchange')
                ->pause(1500)
                ->assertPathBeginsWith('/exchange')
                ->pause(1000)
                ->script([
                    "document.getElementsByName('weight[]')[0].value = '2';",
                    "document.getElementsByName('weight[]')[1].value = '3';",
                    "document.getElementsByName('weight[]')[2].value = '1';",
                    "document.getElementsByName('weight[]')[3].value = '0';"
                ]);

            $browser
                ->type('phone', '08123456789')
                ->type('district', 'Coblong')
                ->type('subdistrict', 'Dago')
                ->type('address', 'Jl. Teknokrat No. 1')
                ->type('date', now()->format('20-06-2025'))
                ->type('time', '10:00')
                ->type('additional_notes', 'Tolong jemput sebelum jam 12.')
                ->attach('photo', base_path('tests/Browser/test-images/sendok.png'))
                ->press('Simpan')
                ->pause(2000);
        });
    }
}
