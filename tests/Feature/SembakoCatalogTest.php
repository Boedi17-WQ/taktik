<?php

namespace Tests\Feature;

use App\Console\Commands\ImportSembakoCatalogCommand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SembakoCatalogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Use active MySQL database without wiping
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'umkm_bi',
        ]);
    }

    /**
     * Test active products count is exactly 25.
     */
    public function test_active_products_count_is_exactly_25(): void
    {
        $activeCount = Product::where('is_active', true)->count();
        $this->assertEquals(25, $activeCount, "Total produk aktif harus tepat 25.");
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
        $historicalProductIds = SaleDetail::distinct()->pluck('product_id')->toArray();
        $this->assertNotEmpty($historicalProductIds, "Harus ada transaksi historis di database umkm_bi.");

        foreach ($historicalProductIds as $id) {
            $product = Product::find($id);
            $this->assertNotNull($product, "Produk historis ID {$id} tidak boleh dihapus dari database.");
            $this->assertFalse($product->is_active, "Produk historis ID {$id} harus diarsipkan (is_active = false).");
        }
    }

    /**
     * Test products index page displays active products and verification banner.
     */
    public function test_products_index_displays_active_catalog_and_verification_banner(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/products');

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
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/products?search=Pepsodent');
        $response->assertStatus(200);
        $response->assertSee('Pasta Gigi Pepsodent');
        $response->assertSee('Kebersihan & Perawatan Diri');
    }

    /**
     * Test products page 2 is accessible.
     */
    public function test_products_page_two_is_accessible(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/products?page=2');
        $response->assertStatus(200);
    }

    /**
     * Test sale creation form only lists active products.
     */
    public function test_sale_creation_form_only_lists_active_products(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/sales/create');

        $response->assertStatus(200);
        $response->assertViewHas('products', function ($products) {
            foreach ($products as $p) {
                if (!$p->is_active) {
                    return false;
                }
            }
            return true;
        });
    }
}
