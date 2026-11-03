<?php

namespace Tests\Feature;

use App\Console\Commands\ImportSembakoCatalogCommand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SembakoCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Artisan::call('taktik:import-sembako-catalog');
    }

    /**
     * Test active products count is exactly 25.
     */
    public function test_active_products_count_is_exactly_25(): void
    {
        $activeCount = Product::where('is_active', true)->count();
        $this->assertEquals(25, $activeCount, 'Total produk aktif harus tepat 25.');
    }

    /**
     * Test all 25 sembako product names, categories, prices, and stock match specification.
     */
    public function test_all_25_sembako_products_match_specification(): void
    {
        $dataset = ImportSembakoCatalogCommand::getSembakoDataset();
        $this->assertCount(25, $dataset);

        foreach ($dataset as $expected) {
            $product = Product::where('is_active', true)
                ->where('name', $expected['name'])
                ->first();

            $this->assertNotNull($product, "Produk '{$expected['name']}' harus ditemukan dalam katalog aktif.");
            $this->assertEquals((float) $expected['price'], (float) $product->price);
            $this->assertEquals((int) $expected['stock'], (int) $product->stock);
            $this->assertEquals((int) $expected['minimum_stock'], (int) $product->minimum_stock);
            $this->assertEquals($expected['category'], $product->category->name);

            // Verification status & description notice
            $this->assertEquals('PERLU_VERIFIKASI', $product->verification_status);
            $this->assertStringContainsString('PERLU DIVERIFIKASI', $product->description);
            $this->assertStringContainsString($expected['unit'], $product->description);
        }
    }

    /**
     * Test import command is idempotent and does not create duplicates.
     */
    public function test_import_command_is_idempotent(): void
    {
        $initialActiveCount = Product::where('is_active', true)->count();
        $initialTotalCount = Product::count();

        // Re-run command
        Artisan::call('taktik:import-sembako-catalog');

        $this->assertEquals($initialActiveCount, Product::where('is_active', true)->count());
        $this->assertEquals($initialTotalCount, Product::count());
    }

    /**
     * Test historical products referenced in sale_details are preserved as archived (is_active = false).
     */
    public function test_historical_products_with_sales_are_preserved_and_archived(): void
    {
        $category = Category::firstOrCreate(['name' => 'Lain-lain']);
        $oldProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Lama Non Sembako',
            'price' => 10000,
            'cost_price' => 7000,
            'stock' => 5,
            'minimum_stock' => 2,
            'is_active' => true,
        ]);

        $sale = Sale::create([
            'invoice_number' => 'INV-TEST-001',
            'user_id' => $this->user->id,
            'sale_date' => now(),
            'subtotal' => 10000,
            'discount' => 0,
            'total_amount' => 10000,
            'paid_amount' => 10000,
            'change_amount' => 0,
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $oldProduct->id,
            'quantity' => 1,
            'price' => 10000,
            'cost_price' => 7000,
            'subtotal' => 10000,
            'profit' => 3000,
        ]);

        // Re-run import
        Artisan::call('taktik:import-sembako-catalog');

        $refreshed = Product::find($oldProduct->id);
        $this->assertNotNull($refreshed, "Produk historis ID {$oldProduct->id} tidak boleh dihapus dari database.");
        $this->assertFalse((bool) $refreshed->is_active, 'Produk historis harus diarsipkan (is_active = false).');
    }

    /**
     * Test products index page displays active products and verification banner.
     */
    public function test_products_index_displays_active_catalog_and_verification_banner(): void
    {
        $response = $this->actingAs($this->user)->get('/products');

        $response->assertStatus(200);
        $response->assertSee('Daftar Produk Toko');
        $response->assertSee('Peringatan: 25 Produk Memerlukan Verifikasi Data');
        $response->assertSee('Perlu Verifikasi');
    }

    /**
     * Test products search finds sembako items.
     */
    public function test_products_search_finds_sembako_items(): void
    {
        $response = $this->actingAs($this->user)->get('/products?search=Pepsodent');
        $response->assertStatus(200);
        $response->assertSee('Pasta Gigi Pepsodent');
        $response->assertSee('Kebersihan &amp; Perawatan Diri', false);
    }

    /**
     * Test products page 2 is accessible.
     */
    public function test_products_page_two_is_accessible(): void
    {
        $response = $this->actingAs($this->user)->get('/products?page=2');
        $response->assertStatus(200);
    }

    /**
     * Test sale creation form only lists active products.
     */
    public function test_sale_creation_form_only_lists_active_products(): void
    {
        $response = $this->actingAs($this->user)->get('/sales/create');

        $response->assertStatus(200);
        $response->assertViewHas('products', function ($products) {
            foreach ($products as $p) {
                if (! $p->is_active) {
                    return false;
                }
            }

            return true;
        });
    }
}
