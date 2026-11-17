<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Customer $customer;

    private Product $product1;

    private Product $product2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->customer = Customer::factory()->create();
        $category = Category::factory()->create();

        $this->product1 = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 10000,
            'stock' => 50,
        ]);

        $this->product2 = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 20000,
            'stock' => 10,
        ]);
    }

    // TEST 13: Unauthenticated user cannot access transaction pages.
    public function test_guests_cannot_access_sales()
    {
        $this->get(route('sales.index'))->assertRedirect(route('login'));
        $this->get(route('sales.create'))->assertRedirect(route('login'));
    }

    // TEST 1: Create one-product transaction.
    // TEST 3: Stock decreases correctly.
    // TEST 9: Subtotal correct.
    // TEST 11: Total correct.
    public function test_users_can_create_single_product_sale()
    {
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 2,
                ],
            ],
            'discount' => 0,
        ]);

        $sale = Sale::first();

        $response->assertRedirect(route('sales.show', $sale));

        $this->assertEquals(20000, $sale->subtotal);
        $this->assertEquals(20000, $sale->total_amount);
        $this->assertCount(1, $sale->saleDetails);

        // Check stock
        $this->product1->refresh();
        $this->assertEquals(48, $this->product1->stock); // 50 - 2
    }

    // TEST 2: Create multi-product transaction.
    // TEST 10: Discount correct.
    public function test_users_can_create_multi_product_sale_with_discount()
    {
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 2, // 20000
                ],
                [
                    'product_id' => $this->product2->id,
                    'quantity' => 3, // 60000
                ],
            ],
            'discount' => 5000,
        ]);

        $sale = Sale::first();

        $this->assertEquals(80000, $sale->subtotal);
        $this->assertEquals(5000, $sale->discount);
        $this->assertEquals(75000, $sale->total_amount); // 80000 - 5000
        $this->assertCount(2, $sale->saleDetails);

        // Check stock
        $this->product1->refresh();
        $this->assertEquals(48, $this->product1->stock);

        $this->product2->refresh();
        $this->assertEquals(7, $this->product2->stock); // 10 - 3
    }

    // TEST 4: Insufficient stock is rejected.
    public function test_insufficient_stock_is_rejected()
    {
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product2->id,
                    'quantity' => 15, // Stock is only 10
                ],
            ],
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('sales', 0);

        // Stock remains unchanged
        $this->product2->refresh();
        $this->assertEquals(10, $this->product2->stock);
    }

    // TEST 5: Negative quantity rejected.
    public function test_negative_quantity_is_rejected_by_validation()
    {
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => -5,
                ],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.quantity');
        $this->assertDatabaseCount('sales', 0);
    }

    // TEST 6: Zero quantity rejected.
    public function test_zero_quantity_is_rejected_by_validation()
    {
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 0,
                ],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.quantity');
        $this->assertDatabaseCount('sales', 0);
    }

    // TEST 7: Invalid customer rejected.
    public function test_invalid_customer_is_rejected()
    {
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => 999, // Invalid
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertSessionHasErrors('customer_id');
        $this->assertDatabaseCount('sales', 0);
    }

    // TEST 8: Invalid product rejected.
    public function test_invalid_product_is_rejected()
    {
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => 999, // Invalid
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.product_id');
        $this->assertDatabaseCount('sales', 0);
    }

    // TEST 12: Transaction rollback works.
    public function test_transaction_rollback_works_on_exception()
    {
        // Try to buy product1 (valid) and product2 (invalid stock)
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1, // Valid
                ],
                [
                    'product_id' => $this->product2->id,
                    'quantity' => 15, // Invalid, stock is 10
                ],
            ],
        ]);

        $response->assertSessionHas('error');

        // Assert transaction rolled back (sale not created)
        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseCount('sale_details', 0);

        // Assert stock was rolled back completely (even for product 1)
        $this->product1->refresh();
        $this->assertEquals(50, $this->product1->stock);

        $this->product2->refresh();
        $this->assertEquals(10, $this->product2->stock);
    }

    // TEST 14: Transaction detail displays correctly.
    public function test_users_can_view_transaction_detail()
    {
        // Create a sale first
        $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => now()->format('Y-m-d'),
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $sale = Sale::first();

        $response = $this->get(route('sales.show', $sale));
        $response->assertStatus(200);
        $response->assertViewHas('sale');
        $response->assertSee($sale->invoice_number);
    }

    // TEST 15: Dashboard reads real transaction totals.
    public function test_dashboard_displays_real_transaction_totals()
    {
        // Create a sale first
        $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => $this->customer->id,
            'sale_date' => now()->format('Y-m-d'),
            'payment_status' => 'Lunas',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas('totalRevenue', 10000);
        $response->assertViewHas('totalTransactions', 1);
        $response->assertViewHas('recentTransactions');
    }

    // TEST 16: Walk-in customer sale without customer_id
    public function test_users_can_create_walkin_customer_sale()
    {
        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => null,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
            'paid_amount' => 15000,
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $sale = Sale::latest('id')->first();
        $response->assertRedirect(route('sales.show', $sale));
        $this->assertNull($sale->customer_id);
        $this->assertEquals('Pelanggan Umum', $sale->customer->name);
        $this->assertEquals(15000, $sale->paid_amount);
        $this->assertEquals(5000, $sale->change_amount);
    }

    // TEST 17: Sale records cost_price and profit accurately
    public function test_sale_records_cost_price_and_profit_accurately()
    {
        $this->product1->update(['cost_price' => 7000]);

        $response = $this->actingAs($this->admin)->post(route('sales.store'), [
            'customer_id' => null,
            'sale_date' => '2026-10-08',
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
            'items' => [
                [
                    'product_id' => $this->product1->id,
                    'quantity' => 2,
                ],
            ],
        ]);

        $sale = Sale::latest('id')->first();
        $detail = $sale->saleDetails->first();

        $this->assertEquals(7000, $detail->cost_price);
        $this->assertEquals(6000, $detail->profit);
        $this->assertEquals(6000, $sale->total_profit);
    }
}
