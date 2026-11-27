<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileUpdateTest extends DuskTestCase
{
    /**
     *  @group profile-test
     * Test the profile update flow including name, email, and image.
     *
     * 
     */
    public function testProfileUpdateFlow()
    {
        $user = User::factory()->create([
            'password' => bcrypt('12345678'),
        ]);

        Storage::fake('public');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                ->type('email', 'user@user.com')
                ->type('password', '12345678')
                ->press('LOG IN')
                ->assertPathIs('/user/dashboard')
                ->press('user')
                ->clickLink('Profile')
                ->assertPathIs('/profile')
                ->assertSee('Profile Information')
                ->type('name', 'Updated Name')
                ->type('email', 'updateddd@example.com')
                ->attach('image', UploadedFile::fake()->image('test-profile-image.jpg'))
                ->press('SAVE')
                ->assertPathIs('/profile')
                ->assertSee('Saved.');
        });
    }
}
