<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeaturedCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function createCatalog(): Catalog
    {
        return Catalog::create([
            'nama' => 'Dompet Kain Perca',
            'deskripsi' => 'Dompet hasil daur ulang kain perca',
            'harga' => 89000,
            'gambar' => 'dompet-kain-perca.jpg',
        ]);
    }

    public function test_homepage_uses_catalog_data_and_links_guests_to_login(): void
    {
        $product = $this->createCatalog();

        $this->get('/')
            ->assertOk()
            ->assertSee($product->nama)
            ->assertSee('Rp 89.000')
            ->assertSee('Login untuk Membeli')
            ->assertSee(route('login'), false)
            ->assertDontSee('Rp. 75.000');
    }

    public function test_user_dashboard_uses_catalog_data_and_links_to_checkout(): void
    {
        $product = $this->createCatalog();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/user/dashboard')
            ->assertOk()
            ->assertSee($product->nama)
            ->assertSee('Rp 89.000')
            ->assertSee(route('order.create', $product), false)
            ->assertSee('Beli Sekarang');
    }

    public function test_homepage_shows_empty_state_without_dummy_products(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada produk di katalog')
            ->assertDontSee('Rp. 75.000');
    }

    public function test_admin_can_open_add_product_form(): void
    {
        $admin = User::factory()->create(['usertype' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.inputcatalog.create'))
            ->assertOk()
            ->assertSee('Tambah Barang Baru')
            ->assertSee('Simpan Barang');
    }
}
