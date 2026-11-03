<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        $this->category = Category::factory()->create();
    }

    public function test_guests_cannot_access_products()
    {
        $this->get(route('products.index'))->assertRedirect(route('login'));
    }

    public function test_users_can_view_products()
    {
        Product::factory(3)->create(['category_id' => $this->category->id]);

        $response = $this->actingAs($this->admin)->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertViewHas('products');
    }

    public function test_users_can_create_product()
    {
        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => 'Produk A',
            'price' => 50000,
            'stock' => 10,
            'minimum_stock' => 5,
            'description' => 'Deskripsi',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Produk A', 'price' => 50000]);
    }

    public function test_users_can_create_product_without_minimum_stock()
    {
        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => 'Produk Tanpa Min Stock',
            'price' => 25000,
            'stock' => 15,
            'description' => 'Deskripsi Tanpa Min',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Produk Tanpa Min Stock',
            'minimum_stock' => 5,
        ]);
    }

    public function test_product_validates_numeric_fields()
    {
        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => 'Produk B',
            'price' => -100, // Invalid
            'stock' => -5,   // Invalid
            'minimum_stock' => -1, // Invalid
        ]);

        $response->assertSessionHasErrors(['price', 'stock', 'minimum_stock']);
    }

    public function test_users_can_update_product()
    {
        $product = Product::factory()->create(['category_id' => $this->category->id, 'name' => 'Lama']);

        $response = $this->actingAs($this->admin)->put(route('products.update', $product), [
            'category_id' => $this->category->id,
            'name' => 'Baru',
            'price' => 100,
            'stock' => 1,
            'minimum_stock' => 1,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Baru']);
    }

    public function test_users_can_delete_product()
    {
        $product = Product::factory()->create(['category_id' => $this->category->id]);

        $response = $this->actingAs($this->admin)->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_status_attribute()
    {
        $outOfStock = Product::factory()->make(['stock' => 0, 'minimum_stock' => 5]);
        $this->assertEquals('OUT OF STOCK', $outOfStock->status);

        $lowStock = Product::factory()->make(['stock' => 5, 'minimum_stock' => 10]);
        $this->assertEquals('LOW STOCK', $lowStock->status);

        $available = Product::factory()->make(['stock' => 20, 'minimum_stock' => 10]);
        $this->assertEquals('AVAILABLE', $available->status);
    }

    public function test_product_cost_price_and_profit_margin_attribute()
    {
        $product = Product::factory()->make([
            'price' => 10000,
            'cost_price' => 7500,
        ]);

        $this->assertEquals(7500, $product->cost_price);
        $this->assertEquals(25.0, $product->profit_margin);
    }

    public function test_product_with_sales_is_archived_instead_of_deleted()
    {
        $product = Product::factory()->create(['category_id' => $this->category->id, 'is_active' => true]);
        $sale = Sale::factory()->create(['user_id' => $this->admin->id]);
        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->price,
            'subtotal' => $product->price,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $product->refresh();
        $this->assertFalse((bool) $product->is_active);
    }

    /*
    |--------------------------------------------------------------------------
    | Mandatory Test Matrix: Form Produk (Strict Input Validation)
    |--------------------------------------------------------------------------
    */

    public function test_product_name_valid_examples_are_accepted(): void
    {
        $validProducts = [
            'Beras SPHP Bulog',
            'Minyakita 1 Liter',
            'Bimoli 2 Liter',
            'Indomie Goreng Spesial',
            'Royco Ayam 100 g',
            'Rinso 1.7 L',
            'Produk A/B 500 ml',
            'Pepsodent Action 123',
            'Sembako & Bumbu + Saus',
        ];

        foreach ($validProducts as $name) {
            $response = $this->actingAs($this->admin)->post(route('products.store'), [
                'category_id' => $this->category->id,
                'name' => $name,
                'price' => 15000,
                'stock' => 10,
            ]);

            $response->assertSessionHasNoErrors();
            $this->assertDatabaseHas('products', ['name' => $name]);
        }
    }

    public function test_product_name_cannot_be_empty(): void
    {
        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => '',
            'price' => 10000,
            'stock' => 5,
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama produk wajib diisi.']);
    }

    public function test_product_name_whitespace_only_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => '       ',
            'price' => 10000,
            'stock' => 5,
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama produk wajib diisi.']);
    }

    public function test_product_name_pure_digits_only_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => '55555555',
            'price' => 10000,
            'stock' => 5,
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama produk tidak boleh hanya berupa angka.']);
    }

    public function test_product_name_symbols_only_is_rejected(): void
    {
        $invalidSymbols = ['.,--//', '....', '---'];

        foreach ($invalidSymbols as $symbols) {
            $response = $this->actingAs($this->admin)->post(route('products.store'), [
                'category_id' => $this->category->id,
                'name' => $symbols,
                'price' => 10000,
                'stock' => 5,
            ]);

            $response->assertSessionHasErrors(['name' => 'Nama produk harus memiliki huruf atau angka.']);
        }
    }

    public function test_product_name_disallowed_symbols_is_rejected(): void
    {
        $invalidNames = [
            'Produk!!!',
            'Minyak @ Murah',
            'Beras #1',
            'Gula $ Diskon',
            'Tepung * Premium',
        ];

        foreach ($invalidNames as $name) {
            $response = $this->actingAs($this->admin)->post(route('products.store'), [
                'category_id' => $this->category->id,
                'name' => $name,
                'price' => 10000,
                'stock' => 5,
            ]);

            $response->assertSessionHasErrors([
                'name' => 'Nama produk hanya boleh berisi huruf, angka, spasi, dan tanda baca yang diperbolehkan.',
            ]);
        }
    }

    public function test_product_name_exact_100_characters_is_accepted(): void
    {
        // 100 chars starting with letters and ending with letter
        $name100 = 'Beras '.str_repeat('A', 94); // exactly 100 chars

        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => $name100,
            'price' => 10000,
            'stock' => 5,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', ['name' => $name100]);
    }

    public function test_product_name_101_characters_is_rejected(): void
    {
        $name101 = 'Beras '.str_repeat('A', 95); // 101 chars

        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => $name101,
            'price' => 10000,
            'stock' => 5,
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama produk maksimal 100 karakter.']);
    }

    public function test_product_name_excess_spaces_are_normalized(): void
    {
        $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'name' => '   Beras    SPHP    Bulog   ',
            'price' => 65000,
            'stock' => 20,
        ]);

        $this->assertDatabaseHas('products', ['name' => 'Beras SPHP Bulog']);
    }

    public function test_product_update_with_valid_name_is_accepted(): void
    {
        $product = Product::factory()->create(['category_id' => $this->category->id, 'name' => 'Nama Lama']);

        $response = $this->actingAs($this->admin)->put(route('products.update', $product), [
            'category_id' => $this->category->id,
            'name' => 'Bimoli 2 Liter (Pouch)',
            'price' => 34000,
            'stock' => 12,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Bimoli 2 Liter (Pouch)']);
    }

    public function test_product_update_with_invalid_name_is_rejected(): void
    {
        $product = Product::factory()->create(['category_id' => $this->category->id, 'name' => 'Nama Lama']);

        $response = $this->actingAs($this->admin)->put(route('products.update', $product), [
            'category_id' => $this->category->id,
            'name' => 'Produk Baru!!!',
            'price' => 10000,
            'stock' => 5,
        ]);

        $response->assertSessionHasErrors([
            'name' => 'Nama produk hanya boleh berisi huruf, angka, spasi, dan tanda baca yang diperbolehkan.',
        ]);
    }

    public function test_users_can_view_create_product_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('products.create'));

        $response->assertStatus(200);
        $response->assertSee('Tambah Produk Baru');
    }

    public function test_users_can_view_edit_product_page(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Pasta Gigi Pepsodent',
            'price' => 13000,
            'stock' => 15,
            'unit' => 'Pcs',
        ]);

        $response = $this->actingAs($this->admin)->get(route('products.edit', $product));

        $response->assertStatus(200);
        $response->assertSee('Pasta Gigi Pepsodent');
        $response->assertSee('Edit Produk');
    }

    public function test_users_can_view_edit_product_page_with_multiple_units(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Indomie Goreng',
            'price' => 3500,
            'stock' => 100,
            'unit' => 'Pcs',
        ]);

        $product->units()->create([
            'unit_name' => 'Dus',
            'conversion_factor' => 40,
            'cost_price' => 120000,
            'price' => 135000,
        ]);

        $response = $this->actingAs($this->admin)->get(route('products.edit', $product));

        $response->assertStatus(200);
        $response->assertSee('Indomie Goreng');
        $response->assertSee('Dus');
    }
}
