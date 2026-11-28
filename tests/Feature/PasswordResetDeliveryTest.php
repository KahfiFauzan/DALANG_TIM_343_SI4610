<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_unconfigured_log_mailer_does_not_claim_to_send_email(): void
    {
        config(['app.env' => 'local', 'mail.default' => 'log']);
        $user = User::factory()->create();
        Notification::fake();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHasErrors(['email']);

        Notification::assertNothingSent();
    }

    public function test_password_reset_throttle_displays_helpful_message(): void
    {
        config(['app.env' => 'testing', 'mail.default' => 'array']);
        $user = User::factory()->create();
        Notification::fake();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHasNoErrors();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHasErrors(['email' => 'Permintaan reset baru saja dibuat. Tunggu sekitar 60 detik, lalu periksa email sebelum mencoba lagi.']);
    }
}
