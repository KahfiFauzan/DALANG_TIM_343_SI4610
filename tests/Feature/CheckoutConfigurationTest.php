<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutConfigurationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function product(): Catalog
    {
        return Catalog::create([
            'nama' => 'Tas',
            'deskripsi' => 'Tas dari bahan daur ulang',
            'harga' => 50000,
            'gambar' => 'tas.jpg',
        ]);
    }

    public function test_pending_order_requires_a_delivery_address(): void
    {
        $user = User::factory()->create();
        $product = $this->product();

        $order = Order::create([
            'user_id' => $user->id,
            'catalog_id' => $product->id,
            'invoice_number' => 'T-'.bin2hex(random_bytes(5)),
            'quantity' => 1,
            'total_price' => 50000,
            'status' => 'pending',
        ]);

        $this->actingAs($user)->get(route('order.detail', $order->id))
            ->assertOk()
            ->assertSee('Alamat pengiriman belum lengkap')
            ->assertDontSee('id="pay-button"', false);

        $this->actingAs($user)->get(route('order.create', $product))
            ->assertOk()
            ->assertSee('Alamat pengiriman belum lengkap');

        $this->actingAs($user)->post(route('order.store'), [
            'catalog_id' => $product->id,
            'jumlah' => 1,
        ])->assertSessionHas('error');
    }

    public function test_payment_page_reports_missing_keys_when_address_is_available(): void
    {
        $user = User::factory()->create();
        $user->userAddress()->create([
            'address' => 'Jalan A 1',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
        ]);
        config(['services.midtrans.server_key' => null, 'services.midtrans.client_key' => null]);
        $product = $this->product();

        $order = Order::create([
            'user_id' => $user->id,
            'catalog_id' => $product->id,
            'invoice_number' => 'T-'.bin2hex(random_bytes(5)),
            'quantity' => 1,
            'total_price' => 50000,
            'status' => 'pending',
        ]);

        $this->actingAs($user)->get(route('order.detail', $order->id))
            ->assertOk()
            ->assertSee('MIDTRANS_SERVER_KEY')
            ->assertDontSee('id="pay-button"', false);
    }
}
