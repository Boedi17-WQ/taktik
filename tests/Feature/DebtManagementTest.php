<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\DebtPayment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use App\Services\SalesAnalyticsService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DebtManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /**
     * Test 1: Guest is redirected to login when accessing debts.
     */
    public function test_guest_is_redirected_to_login_when_accessing_debts(): void
    {
        $response = $this->get('/debts');
        $response->assertRedirect('/login');
    }

    /**
     * Test 2: Authenticated user can view debts index page.
     */
    public function test_authenticated_user_can_view_debts_index(): void
    {
        $response = $this->actingAs($this->user)->get('/debts');

        $response->assertStatus(200);
        $response->assertSee('Buku Kasbon &amp; Piutang Pelanggan', false);
        $response->assertSee('Total Piutang Kasbon');
        $response->assertSee('Nota Kasbon Aktif');
        $response->assertSee('Pelanggan Berhutang');
    }

    /**
     * Test 3: Debts index calculates correct aggregate KPI metrics.
     */
    public function test_debts_index_calculates_correct_aggregate_metrics(): void
    {
        $customer1 = Customer::factory()->create(['name' => 'Pak Budi']);
        $customer2 = Customer::factory()->create(['name' => 'Ibu Siti']);

        // Sale 1: Total 100k, paid 30k => remaining 70k
        Sale::factory()->create([
            'customer_id' => $customer1->id,
            'total_amount' => 100000,
            'paid_amount' => 30000,
            'change_amount' => 0,
            'payment_status' => 'Pending',
        ]);

        // Sale 2: Total 50k, paid 0 => remaining 50k
        Sale::factory()->create([
            'customer_id' => $customer2->id,
            'total_amount' => 50000,
            'paid_amount' => 0,
            'change_amount' => 0,
            'payment_status' => 'Pending',
        ]);

        // Sale 3: Lunas => not counted in pending receivables
        Sale::factory()->create([
            'customer_id' => $customer1->id,
            'total_amount' => 80000,
            'paid_amount' => 80000,
            'payment_status' => 'Lunas',
        ]);

        $response = $this->actingAs($this->user)->get('/debts');

        $response->assertStatus(200);
        $response->assertViewHas('summary', function ($summary) {
            return $summary['total_receivables'] == 120000
                && $summary['active_invoices_count'] == 2
                && $summary['debtors_count'] == 2;
        });
    }

    /**
     * Test 4: Can filter debts by search keyword.
     */
    public function test_can_filter_debts_by_search_keyword(): void
    {
        $customer1 = Customer::factory()->create(['name' => 'Pak Budi']);
        $customer2 = Customer::factory()->create(['name' => 'Ibu Siti']);

        $sale1 = Sale::factory()->create([
            'invoice_number' => 'INV-BUDI-001',
            'customer_id' => $customer1->id,
            'payment_status' => 'Pending',
        ]);

        $sale2 = Sale::factory()->create([
            'invoice_number' => 'INV-SITI-002',
            'customer_id' => $customer2->id,
            'payment_status' => 'Pending',
        ]);

        $response = $this->actingAs($this->user)->get('/debts?search=INV-BUDI');

        $response->assertStatus(200);
        $response->assertSee('INV-BUDI-001');
        $response->assertDontSee('INV-SITI-002');
    }

    /**
     * Test 5: Authenticated user can view specific kasbon invoice details.
     */
    public function test_authenticated_user_can_view_specific_kasbon_details(): void
    {
        $customer = Customer::factory()->create(['name' => 'Mpok Hindun']);
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id, 'name' => 'Beras Pandan Wangi']);

        $sale = Sale::factory()->create([
            'invoice_number' => 'INV-HINDUN-99',
            'customer_id' => $customer->id,
            'total_amount' => 75000,
            'paid_amount' => 25000,
            'payment_status' => 'Pending',
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 75000,
            'cost_price' => 60000,
            'subtotal' => 75000,
            'profit' => 15000,
        ]);

        $response = $this->actingAs($this->user)->get("/debts/{$sale->id}");

        $response->assertStatus(200);
        $response->assertSee('INV-HINDUN-99');
        $response->assertSee('Mpok Hindun');
        $response->assertSee('Beras Pandan Wangi');
        $response->assertSee('Rp 50.000'); // Sisa hutang
    }

    /**
     * Test 6: Partial debt payment records installment and maintains Pending status.
     */
    public function test_partial_debt_payment_records_installment_and_keeps_pending(): void
    {
        $sale = Sale::factory()->create([
            'invoice_number' => 'INV-KASBON-01',
            'total_amount' => 100000,
            'paid_amount' => 0,
            'payment_status' => 'Pending',
        ]);

        $response = $this->actingAs($this->user)->post("/debts/{$sale->id}/payments", [
            'amount' => 35000,
            'payment_date' => Carbon::now()->format('Y-m-d'),
            'payment_method' => 'Tunai',
            'notes' => 'Cicilan pertama',
        ]);

        $response->assertRedirect("/debts/{$sale->id}");
        $response->assertSessionHas('success');

        // Check DebtPayment was created
        $this->assertDatabaseHas('debt_payments', [
            'sale_id' => $sale->id,
            'user_id' => $this->user->id,
            'amount' => 35000,
            'payment_method' => 'Tunai',
            'notes' => 'Cicilan pertama',
        ]);

        // Sale should still be Pending with remaining 65k
        $sale->refresh();
        $this->assertEquals(35000, (float) $sale->paid_amount);
        $this->assertEquals(65000, $sale->remaining_debt);
        $this->assertEquals('Pending', $sale->payment_status);
    }

    /**
     * Test 7: Full debt payoff transitions status to Lunas and automatically contributes to sales analytics revenue.
     */
    public function test_full_debt_payoff_transitions_status_to_lunas_and_enters_sales_analytics(): void
    {
        $today = Carbon::today();
        $analyticsService = app(SalesAnalyticsService::class);

        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 60000,
            'cost_price' => 45000,
        ]);

        $sale = Sale::factory()->create([
            'invoice_number' => 'INV-LUNAS-TEST',
            'sale_date' => $today,
            'subtotal' => 60000,
            'discount' => 0,
            'total_amount' => 60000,
            'paid_amount' => 20000,
            'payment_status' => 'Pending',
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 60000,
            'cost_price' => 45000,
            'subtotal' => 60000,
            'profit' => 15000,
        ]);

        // Initially before payoff: sale is Pending so analytics revenue should NOT include it
        $kpisBefore = $analyticsService->getKPIs($today, $today);
        $this->assertEquals(0, $kpisBefore['revenue']);

        // Pay off the remaining 40k
        $response = $this->actingAs($this->user)->post("/debts/{$sale->id}/payments", [
            'amount' => 40000,
            'payment_date' => $today->format('Y-m-d'),
            'payment_method' => 'QRIS',
            'notes' => 'Pelunasan penuh via QRIS',
        ]);

        $response->assertRedirect("/debts/{$sale->id}");

        $sale->refresh();
        $this->assertEquals(60000, (float) $sale->paid_amount);
        $this->assertEquals(0, $sale->remaining_debt);
        $this->assertEquals('Lunas', $sale->payment_status);

        // Immediately after payoff: sale is LUNAS and enters analytics revenue and gross profit!
        $kpisAfter = $analyticsService->getKPIs($today, $today);
        $this->assertEquals(60000, $kpisAfter['revenue']);
        $this->assertEquals(15000, $kpisAfter['profit']);
        $this->assertEquals(1, $kpisAfter['transactions']);
    }

    /**
     * Test 8: Cannot pay an already Lunas sale.
     */
    public function test_cannot_pay_already_lunas_sale(): void
    {
        $sale = Sale::factory()->create([
            'total_amount' => 50000,
            'paid_amount' => 50000,
            'payment_status' => 'Lunas',
        ]);

        $response = $this->actingAs($this->user)->post("/debts/{$sale->id}/payments", [
            'amount' => 10000,
            'payment_date' => Carbon::now()->format('Y-m-d'),
            'payment_method' => 'Tunai',
        ]);

        $response->assertSessionHas('error');
    }

    /**
     * Test 9: Payment validation rejects zero or negative amount.
     */
    public function test_payment_validation_rejects_invalid_amount(): void
    {
        $sale = Sale::factory()->create([
            'total_amount' => 50000,
            'paid_amount' => 0,
            'payment_status' => 'Pending',
        ]);

        $response = $this->actingAs($this->user)->post("/debts/{$sale->id}/payments", [
            'amount' => 0,
            'payment_date' => Carbon::now()->format('Y-m-d'),
            'payment_method' => 'Tunai',
        ]);

        $response->assertSessionHasErrors(['amount']);
    }
}
