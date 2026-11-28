<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DemoQrCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config([
            'services.demo_qr.enabled' => true,
            'services.midtrans.is_production' => false,
            'services.midtrans.server_key' => null,
            'services.midtrans.client_key' => null,
            'app.url' => 'http://192.168.1.10:8000',
        ]);
    }

    private function product(): Catalog
    {
        return Catalog::create([
            'nama' => 'Tas Daur Ulang',
            'deskripsi' => 'Contoh',
            'harga' => 50000,
            'gambar' => 'tas.jpg',
        ]);
    }

    private function demoOrder(User $user): Order
    {
        return Order::create([
            'user_id' => $user->id,
            'catalog_id' => $this->product()->id,
            'invoice_number' => 'DEMO-'.bin2hex(random_bytes(6)),
            'quantity' => 1,
            'total_price' => 50000,
            'address' => 'Jalan Contoh, Bandung, Jawa Barat',
            'status' => 'pending',
            'payment_method' => 'demo_qr',
        ]);
    }

    public function test_checkout_creates_demo_order_without_gateway_key(): void
    {
        $user = User::factory()->create();
        $user->userAddress()->create([
            'address' => 'Jalan Contoh',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
        ]);
        $product = $this->product();
        $this->actingAs($user)->post(route('order.store'), [
            'catalog_id' => $product->id, 'jumlah' => 2,
        ])->assertRedirect();

        $order = Order::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('demo_qr', $order->payment_method);
        $this->assertSame('pending', $order->status);
        $this->actingAs($user)->get(route('order.detail', $order->id))
            ->assertOk()
            ->assertSee('demo-qr-code')
            ->assertSee('QR DEMO')
            ->assertDontSee('id="pay-button"', false);
    }

    public function test_signed_qr_link_allows_phone_confirmation(): void
    {
        $order = $this->demoOrder(User::factory()->create());
        $show = URL::temporarySignedRoute('demo.payment.show', now()->addMinutes(20), ['order' => $order->id], absolute: false);
        $complete = URL::temporarySignedRoute('demo.payment.complete', now()->addMinutes(20), ['order' => $order->id], absolute: false);

        $this->get($show)->assertOk()->assertSee('Konfirmasi Pembayaran Simulasi');
        $this->post($complete)->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id, 'payment_method' => 'demo_qr', 'status' => 'demo_paid',
        ]);
        $this->get($show)->assertOk()->assertSee('Pembayaran Berhasil (DEMO)');
        $this->post($complete)->assertRedirect();
    }

    public function test_unsigned_link_is_rejected_and_demo_can_be_disabled(): void
    {
        $order = $this->demoOrder(User::factory()->create());
        $this->get('/demo-payment/'.$order->id)->assertForbidden();
        $signed = URL::temporarySignedRoute('demo.payment.show', now()->addMinutes(5), ['order' => $order->id], absolute: false);
        config(['services.demo_qr.enabled' => false]);
        $this->get($signed)->assertNotFound();
    }

    public function test_demo_confirmation_cannot_change_midtrans_order(): void
    {
        $order = $this->demoOrder(User::factory()->create());
        $order->update(['payment_method' => 'midtrans']);
        $signed = URL::temporarySignedRoute('demo.payment.complete', now()->addMinutes(5), ['order' => $order->id], absolute: false);
        $this->post($signed)->assertNotFound();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'pending']);
    }

    public function test_only_owner_may_poll_payment_status(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $order = $this->demoOrder($owner);
        $this->actingAs($stranger)->getJson(route('demo.order.status', $order->id))->assertNotFound();
        $this->actingAs($owner)->getJson(route('demo.order.status', $order->id))
            ->assertOk()->assertJson(['status' => 'pending', 'demo' => true]);
    }
}
