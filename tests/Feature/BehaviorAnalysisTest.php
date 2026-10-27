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

class BehaviorAnalysisTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
    }

    public function test_behavior_analysis_page_loads_successfully()
    {
        $response = $this->actingAs($this->user)->get(route('behavior.index'));
        $response->assertStatus(200);
        $response->assertSee('Analisis Perilaku');
    }

    public function test_customer_behavior_metrics_calculation()
    {
        $customer = Customer::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $sale1 = Sale::create([
            'invoice_number' => 'INV-001',
            'customer_id' => $customer->id,
            'user_id' => $this->user->id,
            'sale_date' => Carbon::now()->subDays(2),
            'subtotal' => 100000,
            'total_amount' => 100000,
            'payment_status' => 'Lunas'
        ]);

        SaleDetail::create([
            'sale_id' => $sale1->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 50000,
            'subtotal' => 100000
        ]);

        $sale2 = Sale::create([
            'invoice_number' => 'INV-002',
            'customer_id' => $customer->id,
            'user_id' => $this->user->id,
            'sale_date' => Carbon::now()->subDays(1),
            'subtotal' => 50000,
            'total_amount' => 50000,
            'payment_status' => 'Lunas'
        ]);

        SaleDetail::create([
            'sale_id' => $sale2->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 50000,
            'subtotal' => 50000
        ]);

        // Cancelled sale (should be ignored)
        Sale::create([
            'invoice_number' => 'INV-003',
            'customer_id' => $customer->id,
            'user_id' => $this->user->id,
            'sale_date' => Carbon::now(),
            'subtotal' => 50000,
            'total_amount' => 50000,
            'payment_status' => 'Dibatalkan'
        ]);

        $customerService = app(\App\Services\CustomerBehaviorAnalysisService::class);
        $result = $customerService->analyzeCustomers(Carbon::now()->subDays(7), Carbon::now());

        $this->assertEquals(1, $result['summary']['active_customers']);
        $this->assertEquals(2, $result['summary']['total_transactions']);
        $this->assertEquals(150000, $result['summary']['total_spend']);
        $this->assertEquals(75000, $result['summary']['avg_transaction_all']);

        $customerData = collect($result['customers'])->firstWhere('id', $customer->id);
        $this->assertEquals(2, $customerData['transactions']);
        $this->assertEquals(150000, $customerData['total_spend']);
        $this->assertEquals(3, $customerData['total_quantity']);
        $this->assertEquals(75000, $customerData['avg_transaction']);
    }

    public function test_product_behavior_metrics_calculation()
    {
        $customer = Customer::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id, 'stock' => 5]);

        $sale = Sale::create([
            'invoice_number' => 'INV-001',
            'customer_id' => $customer->id,
            'user_id' => $this->user->id,
            'sale_date' => Carbon::now()->subDays(2),
            'subtotal' => 100000,
            'total_amount' => 100000,
            'payment_status' => 'Lunas'
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 50000,
            'subtotal' => 100000
        ]);

        $productService = app(\App\Services\ProductBehaviorAnalysisService::class);
        $result = $productService->analyzeProducts(Carbon::now()->subDays(7), Carbon::now());

        $this->assertEquals(1, $result['summary']['total_products_sold']);
        $this->assertEquals(2, $result['summary']['total_units_sold']);
        
        $productData = collect($result['products'])->firstWhere('id', $product->id);
        $this->assertEquals(2, $productData['units_sold']);
        $this->assertEquals(100000, $productData['revenue']);
        $this->assertEquals(1, $productData['transactions']);
        $this->assertEquals(5, $productData['stock']);
    }

    public function test_empty_state_handling()
    {
        $customerService = app(\App\Services\CustomerBehaviorAnalysisService::class);
        $result = $customerService->analyzeCustomers(Carbon::now()->subDays(7), Carbon::now());
        
        $this->assertEquals(0, $result['summary']['active_customers']);
        $this->assertEquals(0, $result['summary']['total_transactions']);

        $response = $this->actingAs($this->user)->get(route('behavior.index'));
        $response->assertSee('Belum ada data pada periode ini');
    }
}
