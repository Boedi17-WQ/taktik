<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_analytics_page_loads_and_calculates_kpis()
    {
        $customer = Customer::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 10000,
        ]);

        $sale = Sale::create([
            'invoice_number' => 'INV-TEST-001',
            'customer_id' => $customer->id,
            'user_id' => $this->admin->id,
            'sale_date' => Carbon::now()->format('Y-m-d H:i:s'),
            'subtotal' => 20000,
            'discount' => 0,
            'total_amount' => 20000,
            'payment_status' => 'Lunas',
            'notes' => null,
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 10000,
            'subtotal' => 20000,
        ]);

        $response = $this->actingAs($this->admin)->get(route('analytics.index'));
        $response->assertStatus(200);

        // Verify Data presence
        $response->assertViewHas('kpis');
        $response->assertViewHas('trend');
        $response->assertViewHas('products');
        
        $kpis = $response->viewData('kpis');
        $this->assertEquals(20000, $kpis['revenue']);
        $this->assertEquals(1, $kpis['transactions']);
        $this->assertEquals(2, $kpis['units_sold']);
    }

    public function test_analytics_ignores_pending_transactions()
    {
        $customer = Customer::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['price' => 10000]);

        $sale = Sale::create([
            'invoice_number' => 'INV-TEST-002',
            'customer_id' => $customer->id,
            'user_id' => $this->admin->id,
            'sale_date' => Carbon::now()->format('Y-m-d H:i:s'),
            'subtotal' => 10000,
            'discount' => 0,
            'total_amount' => 10000,
            'payment_status' => 'Pending',
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 10000,
            'subtotal' => 10000,
        ]);

        $response = $this->actingAs($this->admin)->get(route('analytics.index'));
        $kpis = $response->viewData('kpis');

        $this->assertEquals(0, $kpis['revenue']);
        $this->assertEquals(0, $kpis['transactions']);
        $this->assertEquals(0, $kpis['units_sold']);
    }
}
