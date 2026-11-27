<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_must_log_in_to_open_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/user/dashboard')->assertRedirect(route('login'));
    }

    public function test_registration_opens_user_dashboard_and_logout_works(): void
    {
        $response = $this->post('/register', [
            'name' => 'DALANG Test',
            'email' => 'dalang-test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();
        $this->assertSame('user', auth()->user()->usertype);
        $this->get('/dashboard')->assertRedirect(route('user.dashboard'));
        $this->get('/user/dashboard')->assertOk()->assertSee('Selamat Datang di WEBSITE DALANG!');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_admin_and_user_are_sent_to_the_correct_dashboard(): void
    {
        $admin = User::factory()->create(['usertype' => 'admin']);
        $user = User::factory()->create(['usertype' => 'user']);

        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/user/dashboard')->assertForbidden();

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('user.dashboard'));
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }
}
