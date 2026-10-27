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

class BusinessDecisionEngineTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
    }

    public function test_decision_engine_detects_out_of_stock()
    {
        $category = Category::factory()->create();
        // Product 1: Out of stock but has sales -> Rule B
        $product1 = Product::factory()->create(['category_id' => $category->id, 'stock' => 0]);
        // Product 2: Low stock but has sales -> Rule A
        $product2 = Product::factory()->create(['category_id' => $category->id, 'stock' => 5]);
        $customer = Customer::factory()->create();

        $sale = Sale::create([
            'invoice_number' => 'INV-001',
            'customer_id' => $customer->id,
            'user_id' => $this->user->id,
            'sale_date' => Carbon::now(),
            'subtotal' => 200000,
            'total_amount' => 200000,
            'payment_status' => 'Lunas'
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product1->id,
            'quantity' => 1,
            'price' => 100000,
            'subtotal' => 100000
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product2->id,
            'quantity' => 1,
            'price' => 100000,
            'subtotal' => 100000
        ]);

        $engine = app(\App\Services\BusinessDecisionEngine::class);
        $findings = $engine->evaluate(Carbon::now()->subDays(7), Carbon::now(), '7 Hari Terakhir');

        $ids = array_map(fn($f) => $f->id, $findings);
        
        $this->assertTrue(in_array('RULE-B-'.$product1->id, $ids));
        $this->assertTrue(in_array('RULE-A-'.$product2->id, $ids));
    }

    public function test_decision_engine_detects_idle_customer()
    {
        $customer = Customer::factory()->create();
        
        // Transaction 40 days ago
        Sale::create([
            'invoice_number' => 'INV-OLD',
            'customer_id' => $customer->id,
            'user_id' => $this->user->id,
            'sale_date' => Carbon::now()->subDays(40),
            'subtotal' => 100000,
            'total_amount' => 100000,
            'payment_status' => 'Lunas'
        ]);

        $engine = app(\App\Services\BusinessDecisionEngine::class);
        $findings = $engine->evaluate(Carbon::now()->subDays(60), Carbon::now(), '60 Hari Terakhir');

        $ids = array_map(fn($f) => $f->id, $findings);
        $this->assertTrue(in_array('RULE-F-'.$customer->id, $ids));
    }

    public function test_decision_page_loads()
    {
        $response = $this->actingAs($this->user)->get(route('decisions.index'));
        $response->assertStatus(200);
        $response->assertSee('Pusat Keputusan Bisnis');
    }
}
