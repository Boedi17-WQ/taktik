<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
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
}
