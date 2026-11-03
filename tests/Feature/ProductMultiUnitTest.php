<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductMultiUnitTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->category = Category::factory()->create(['name' => 'Sembako']);
    }

    /**
     * Test creating a product with a base unit and wholesale units.
     */
    public function test_can_create_product_with_base_unit_and_wholesale_units(): void
    {
        $payload = [
            'category_id' => $this->category->id,
            'name' => 'Indomie Goreng Spesial 85g',
            'unit' => 'Bungkus',
            'price' => 3100,
            'cost_price' => 2600,
            'stock' => 100,
            'minimum_stock' => 10,
            'description' => 'Mi instan goreng favorit',
            'units' => [
                [
                    'unit_name' => 'Dus',
                    'conversion_factor' => 40,
                    'price' => 118000,
                    'cost_price' => 104000,
                ],
                [
                    'unit_name' => 'Renceng',
                    'conversion_factor' => 10,
                    'price' => 30500,
                    'cost_price' => 26000,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('products.store'), $payload);

        $response->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Indomie Goreng Spesial 85g',
            'unit' => 'Bungkus',
            'stock' => 100,
        ]);

        $product = Product::where('name', 'Indomie Goreng Spesial 85g')->first();
        $this->assertNotNull($product);
        $this->assertCount(2, $product->units);

        $this->assertDatabaseHas('product_units', [
            'product_id' => $product->id,
            'unit_name' => 'Dus',
            'conversion_factor' => 40,
        ]);

        // Test stock breakdown helper (100 bungkus = 2 dus + 20 bungkus)
        $this->assertEquals('100 Bungkus (2 Dus + 20 Bungkus)', $product->stock_breakdown);
    }

    /**
     * Test updating a product and synchronizing wholesale units.
     */
    public function test_can_update_product_and_sync_wholesale_units(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Minyak Goreng Kita 1L',
            'unit' => 'Bantal',
            'price' => 15000,
            'cost_price' => 13500,
            'stock' => 50,
        ]);

        $initialUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_name' => 'Dus Lama',
            'conversion_factor' => 12,
            'price' => 175000,
            'cost_price' => 162000,
        ]);

        // Update: change Dus Lama to Karton, add Bal, remove Dus Lama ID to replace it
        $updatePayload = [
            'category_id' => $this->category->id,
            'name' => 'Minyak Goreng Kita 1L Refill',
            'unit' => 'Pouch',
            'price' => 15500,
            'cost_price' => 14000,
            'stock' => 60,
            'minimum_stock' => 5,
            'description' => 'Minyak pouch kemasan bantal',
            'units' => [
                [
                    'id' => $initialUnit->id,
                    'unit_name' => 'Karton',
                    'conversion_factor' => 12,
                    'price' => 180000,
                    'cost_price' => 165000,
                ],
                [
                    'unit_name' => 'Krat Mini',
                    'conversion_factor' => 6,
                    'price' => 91000,
                    'cost_price' => 84000,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->put(route('products.update', $product), $updatePayload);

        $response->assertRedirect(route('products.index'));

        $product->refresh();
        $this->assertEquals('Minyak Goreng Kita 1L Refill', $product->name);
        $this->assertEquals('Pouch', $product->unit);
        $this->assertCount(2, $product->units);

        $this->assertDatabaseHas('product_units', [
            'id' => $initialUnit->id,
            'unit_name' => 'Karton',
            'price' => 180000,
        ]);

        $this->assertDatabaseHas('product_units', [
            'product_id' => $product->id,
            'unit_name' => 'Krat Mini',
            'conversion_factor' => 6,
        ]);
    }

    /**
     * Test sale in wholesale units deducts proportional base stock and calculates profit accurately.
     */
    public function test_sale_in_wholesale_unit_deducts_proportional_base_stock_and_calculates_profit(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Kopi Kapal Api Special Mix',
            'unit' => 'Sachet',
            'price' => 1500,
            'cost_price' => 1200,
            'stock' => 100, // 100 sachet
        ]);

        $renceng = ProductUnit::create([
            'product_id' => $product->id,
            'unit_name' => 'Renceng',
            'conversion_factor' => 10, // 1 renceng = 10 sachet
            'price' => 14000,
            'cost_price' => 12000,
        ]);

        $customer = Customer::factory()->create();

        $salePayload = [
            'customer_id' => $customer->id,
            'sale_date' => now()->toDateString(),
            'discount' => 0,
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
            'paid_amount' => 50000,
            'items' => [
                [
                    'product_id' => $product->id,
                    'product_unit_id' => $renceng->id,
                    'quantity' => 3, // 3 renceng = 30 sachet
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('sales.store'), $salePayload);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        // Check base stock deduction: 100 - (3 * 10) = 70 sachet
        $product->refresh();
        $this->assertEquals(70, $product->stock);

        // Verify sale record
        $this->assertDatabaseHas('sales', [
            'customer_id' => $customer->id,
            'subtotal' => 42000, // 3 * 14000
            'total_amount' => 42000,
            'paid_amount' => 50000,
            'change_amount' => 8000,
            'payment_status' => 'Lunas',
        ]);

        // Verify sale details record with unit details
        $this->assertDatabaseHas('sale_details', [
            'product_id' => $product->id,
            'product_unit_id' => $renceng->id,
            'unit_name' => 'Renceng',
            'conversion_factor' => 10,
            'quantity' => 3,
            'price' => 14000,
            'subtotal' => 42000,
            'profit' => 6000, // (14000 - 12000) * 3 = 6000
        ]);
    }

    /**
     * Test sale in wholesale units fails when base stock is insufficient.
     */
    public function test_sale_in_wholesale_unit_fails_when_base_stock_insufficient(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Beras Pandan Wangi 5Kg',
            'unit' => 'Karung',
            'price' => 75000,
            'cost_price' => 68000,
            'stock' => 5, // Only 5 karung in stock
        ]);

        $bal = ProductUnit::create([
            'product_id' => $product->id,
            'unit_name' => 'Bal Besar',
            'conversion_factor' => 10, // 1 bal = 10 karung
            'price' => 730000,
            'cost_price' => 670000,
        ]);

        $salePayload = [
            'customer_id' => null,
            'sale_date' => now()->toDateString(),
            'discount' => 0,
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
            'paid_amount' => 730000,
            'items' => [
                [
                    'product_id' => $product->id,
                    'product_unit_id' => $bal->id,
                    'quantity' => 1, // Requires 10 karung, but stock is only 5
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('sales.store'), $salePayload);

        $response->assertSessionHas('error');

        // Verify stock remains untouched
        $product->refresh();
        $this->assertEquals(5, $product->stock);

        // Verify no sale was created
        $this->assertDatabaseCount('sales', 0);
    }

    /**
     * Test product show page displays stock breakdown and wholesale units table.
     */
    public function test_product_detail_page_displays_stock_breakdown_and_wholesale_units(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Tepung Terigu Segitiga Biru 1Kg',
            'unit' => 'Kg',
            'price' => 12000,
            'cost_price' => 10500,
            'stock' => 55,
        ]);

        ProductUnit::create([
            'product_id' => $product->id,
            'unit_name' => 'Dus',
            'conversion_factor' => 25,
            'price' => 290000,
            'cost_price' => 260000,
        ]);

        $response = $this->actingAs($this->user)->get(route('products.show', $product));

        $response->assertStatus(200);
        $response->assertSee('Tepung Terigu Segitiga Biru 1Kg');
        $response->assertSee('Satuan Dasar:');
        $response->assertSee('Kg');
        $response->assertSee('55 Kg');
        $response->assertSee('55 Kg (2 Dus + 5 Kg)');
        $response->assertSee('Dus');
        $response->assertSee('1 Dus =');
        $response->assertSee('25');
    }

    /**
     * Test cashier sales create page loads products with their multi-units.
     */
    public function test_pos_create_page_loads_with_multi_units(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Gula Pasir Gulaku 1Kg',
            'unit' => 'Kg',
            'price' => 18000,
            'cost_price' => 16000,
            'stock' => 100,
        ]);

        ProductUnit::create([
            'product_id' => $product->id,
            'unit_name' => 'Karung',
            'conversion_factor' => 50,
            'price' => 880000,
            'cost_price' => 800000,
        ]);

        $response = $this->actingAs($this->user)->get(route('sales.create'));

        $response->assertStatus(200);
        $response->assertSee('Gula Pasir Gulaku 1Kg');
        $response->assertSee('Karung');
        $response->assertSee('Satuan Jual');
    }
}
