<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_guests_cannot_access_categories()
    {
        $this->get(route('categories.index'))->assertRedirect(route('login'));
    }

    public function test_users_can_view_categories()
    {
        Category::factory(3)->create();

        $response = $this->actingAs($this->admin)->get(route('categories.index'));

        $response->assertStatus(200);
        $response->assertViewHas('categories');
    }

    public function test_users_can_create_category()
    {
        $response = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => 'Kategori Baru',
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Kategori Baru']);
    }

    public function test_category_requires_name()
    {
        $response = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_users_can_update_category()
    {
        $category = Category::factory()->create(['name' => 'Lama']);

        $response = $this->actingAs($this->admin)->put(route('categories.update', $category), [
            'name' => 'Baru',
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Baru']);
    }

    public function test_users_can_delete_empty_category()
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_users_cannot_delete_category_with_products()
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->admin)->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
