<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormValidationAndHandlingTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->category = Category::factory()->create(['name' => 'Bahan Pokok']);
    }

    /**
     * Test empty product submission fails with validation errors.
     */
    public function test_empty_product_form_submission_fails(): void
    {
        $response = $this->actingAs($this->user)->post(route('products.store'), []);

        $response->assertSessionHasErrors(['name', 'category_id', 'price', 'stock']);
        $this->assertDatabaseCount('products', 0);
    }

    /**
     * Test negative values in product form are rejected.
     */
    public function test_negative_values_in_product_form_are_rejected(): void
    {
        $response = $this->actingAs($this->user)->post(route('products.store'), [
            'name' => 'Minyak Goreng 1L',
            'category_id' => $this->category->id,
            'price' => -15000,
            'cost_price' => -12000,
            'stock' => -10,
            'minimum_stock' => -2,
        ]);

        $response->assertSessionHasErrors(['price', 'cost_price', 'stock', 'minimum_stock']);
    }

    /**
     * Test invalid customer phone and email formats are rejected.
     */
    public function test_invalid_customer_phone_and_email_are_rejected(): void
    {
        $response = $this->actingAs($this->user)->post(route('customers.store'), [
            'name' => 'Pelanggan Uji',
            'phone' => 'bukan-nomor-telepon',
            'email' => 'format-email-salah',
        ]);

        $response->assertSessionHasErrors(['phone', 'email']);
    }

    /**
     * Test duplicate category name is rejected.
     */
    public function test_duplicate_category_name_is_rejected(): void
    {
        $response = $this->actingAs($this->user)->post(route('categories.store'), [
            'name' => 'Bahan Pokok',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    /**
     * Test duplicate customer email is rejected on create.
     */
    public function test_duplicate_customer_email_is_rejected(): void
    {
        Customer::factory()->create(['email' => 'budi@example.com']);

        $response = $this->actingAs($this->user)->post(route('customers.store'), [
            'name' => 'Budi Baru',
            'email' => 'budi@example.com',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test sale without items fails validation.
     */
    public function test_sale_without_items_fails_validation(): void
    {
        $response = $this->actingAs($this->user)->post(route('sales.store'), [
            'sale_date' => date('Y-m-d'),
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
            'items' => [],
        ]);

        $response->assertSessionHasErrors(['items']);
    }

    /**
     * Test pending sale (kasbon) requires customer_id.
     */
    public function test_pending_kasbon_sale_requires_customer(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'price' => 10000,
            'stock' => 20,
        ]);

        $response = $this->actingAs($this->user)->post(route('sales.store'), [
            'customer_id' => '',
            'sale_date' => date('Y-m-d'),
            'payment_status' => 'Pending',
            'payment_method' => 'Tunai',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ]);

        $response->assertSessionHasErrors(['customer_id']);
        $this->assertDatabaseCount('sales', 0);
    }

    /**
     * Test sale with insufficient stock is rejected with error flash and does not reduce stock.
     */
    public function test_sale_with_insufficient_stock_fails_safely(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'price' => 10000,
            'stock' => 5,
        ]);

        $response = $this->actingAs($this->user)->post(route('sales.store'), [
            'sale_date' => date('Y-m-d'),
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10], // Exceeds available stock 5
            ],
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('sales', 0);
        $this->assertEquals(5, $product->fresh()->stock); // Stock remains untouched
    }

    /**
     * Test valid sale is created and stock decreases correctly.
     */
    public function test_valid_sale_decreases_stock_and_creates_records(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'price' => 15000,
            'cost_price' => 12000,
            'stock' => 20,
        ]);

        $response = $this->actingAs($this->user)->post(route('sales.store'), [
            'sale_date' => date('Y-m-d'),
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
            'paid_amount' => 50000,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('sales', 1);
        $this->assertEquals(18, $product->fresh()->stock);

        $sale = Sale::first();
        $this->assertEquals(30000, (float) $sale->total_amount);
        $this->assertEquals(20000, (float) $sale->change_amount);
    }

    /**
     * Test debt payment validation on nominal amount.
     */
    public function test_debt_payment_requires_positive_amount(): void
    {
        $customer = Customer::factory()->create();
        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'payment_status' => 'Pending',
            'total_amount' => 50000,
            'paid_amount' => 0,
        ]);

        $response = $this->actingAs($this->user)->post(route('debts.payments.store', $sale), [
            'amount' => 0, // Invalid: must be min:1
            'payment_date' => date('Y-m-d'),
            'payment_method' => 'Tunai',
        ]);

        $response->assertSessionHasErrors(['amount']);
    }

    /**
     * Test valid debt payment succeeds and updates remaining debt.
     */
    public function test_valid_debt_payment_records_and_updates_sale(): void
    {
        $customer = Customer::factory()->create();
        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'payment_status' => 'Pending',
            'total_amount' => 50000,
            'paid_amount' => 20000,
        ]);

        $response = $this->actingAs($this->user)->post(route('debts.payments.store', $sale), [
            'amount' => 30000,
            'payment_date' => date('Y-m-d'),
            'payment_method' => 'Tunai',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals('Lunas', $sale->fresh()->payment_status);
        $this->assertEquals(50000, (float) $sale->fresh()->paid_amount);
    }
}
