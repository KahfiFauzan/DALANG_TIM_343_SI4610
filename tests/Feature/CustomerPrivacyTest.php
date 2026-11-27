<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Cart;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPrivacyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function makeOrder(User $user): Order
    {
        $catalog = Catalog::create([
            'nama' => 'Tas Daur Ulang',
            'deskripsi' => 'Contoh',
            'harga' => 50000,
            'gambar' => 'example.jpg',
        ]);

        return Order::create([
            'user_id' => $user->id,
            'catalog_id' => $catalog->id,
            'invoice_number' => 'TEST-'.bin2hex(random_bytes(6)),
            'quantity' => 1,
            'total_price' => 50000,
            'status' => 'pending',
        ]);
    }

    public function test_customer_cannot_read_other_customers_order(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $this->assertSame('user', $stranger->usertype);
        $order = $this->makeOrder($owner);

        $this->actingAs($stranger)->get('/orders')->assertDontSee($order->invoice_number);
        $this->actingAs($stranger)->get('/order/'.$order->id)->assertNotFound();
    }

    public function test_customer_cannot_modify_another_customers_cart(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $order = $this->makeOrder($owner);
        $cart = Cart::create([
            'user_id' => $owner->id,
            'catalog_id' => $order->catalog_id,
            'jumlah' => 1,
        ]);

        $this->actingAs($stranger)->put('/cart/'.$cart->id, ['jumlah' => 10])->assertNotFound();
        $this->actingAs($stranger)->delete('/cart/'.$cart->id)->assertNotFound();
        $this->assertDatabaseHas('carts', ['id' => $cart->id, 'jumlah' => 1]);
    }

    public function test_midtrans_notification_with_invalid_signature_is_rejected(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        $owner = User::factory()->create();
        $order = $this->makeOrder($owner);

        $this->postJson('/midtrans/notification', [
            'order_id' => $order->invoice_number,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid',
        ])->assertForbidden();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'pending']);
    }

    public function test_midtrans_signed_settlement_updates_only_the_matching_order(): void
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        $owner = User::factory()->create();
        $order = $this->makeOrder($owner);
        $other = $this->makeOrder($owner);
        $amount = '50000.00';
        $signature = hash('sha512', $order->invoice_number.'200'.$amount.'test-server-key');

        $this->postJson('/midtrans/notification', [
            'order_id' => $order->invoice_number,
            'status_code' => '200',
            'gross_amount' => $amount,
            'transaction_status' => 'settlement',
            'signature_key' => $signature,
        ])->assertOk();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'settlement']);
        $this->assertDatabaseHas('orders', ['id' => $other->id, 'status' => 'pending']);
    }
}
