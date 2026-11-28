<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200)
            ->assertSee('Buat Akun DALANG')
            ->assertSee('Daftar Akun')
            ->assertSee(route('login'), false);
    }

    public function test_login_page_has_link_to_registration(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Belum punya akun DALANG?')
            ->assertSee('Daftar Sekarang')
            ->assertSee('href="'.route('register').'"', false);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'usertype' => 'user',
        ]);

        // A newly registered customer should be able to open the dashboard.
        $this->get(route('user.dashboard'))->assertOk();
    }

    public function test_registered_users_can_log_in_after_logging_out(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'customer@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('user.dashboard'));

        $this->post(route('logout'))->assertRedirect('/');

        $this->post(route('login'), [
            'email' => 'customer@example.com',
            'password' => 'password',
        ])->assertRedirect(route('user.dashboard'));

        $this->assertAuthenticated();
    }
}
