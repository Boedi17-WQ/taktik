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

        $response->assertSessionHasErrors(['name' => 'Nama kategori wajib diisi.']);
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

    /*
    |--------------------------------------------------------------------------
    | Mandatory Test Matrix: Form Kategori (Strict Input Validation)
    |--------------------------------------------------------------------------
    */

    public function test_category_name_valid_examples_are_accepted(): void
    {
        $validCategories = [
            'Makanan',
            'Minuman',
            'Bahan Pokok',
            'Perawatan Tubuh',
        ];

        foreach ($validCategories as $name) {
            $response = $this->actingAs($this->admin)->post(route('categories.store'), [
                'name' => $name,
            ]);

            $response->assertSessionHasNoErrors();
            $this->assertDatabaseHas('categories', ['name' => $name]);
        }
    }

    public function test_category_name_with_numbers_is_rejected(): void
    {
        $invalidNames = ['Makanan123', '123456'];

        foreach ($invalidNames as $name) {
            $response = $this->actingAs($this->admin)->post(route('categories.store'), [
                'name' => $name,
            ]);

            $response->assertSessionHasErrors(['name' => 'Nama kategori hanya boleh berisi huruf dan spasi.']);
        }
    }

    public function test_category_name_with_symbols_is_rejected(): void
    {
        $invalidNames = [
            'Makanan & Minuman',
            'Kategori-Produk',
            'Kategori_Produk',
            'Kategori@Toko',
            'Kategori!',
        ];

        foreach ($invalidNames as $name) {
            $response = $this->actingAs($this->admin)->post(route('categories.store'), [
                'name' => $name,
            ]);

            $response->assertSessionHasErrors(['name' => 'Nama kategori hanya boleh berisi huruf dan spasi.']);
        }
    }

    public function test_category_name_whitespace_only_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => '      ',
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama kategori wajib diisi.']);
    }

    public function test_category_name_exact_30_characters_is_accepted(): void
    {
        $name30 = str_repeat('A', 30);

        $response = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => $name30,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('categories', ['name' => $name30]);
    }

    public function test_category_name_31_characters_is_rejected(): void
    {
        $name31 = str_repeat('A', 31);

        $response = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => $name31,
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama kategori maksimal 30 karakter.']);
    }

    public function test_category_name_excess_spaces_are_normalized(): void
    {
        $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => '   Makanan    Ringan   ',
        ]);

        $this->assertDatabaseHas('categories', ['name' => 'Makanan Ringan']);
    }

    public function test_category_duplicate_name_is_rejected_on_create(): void
    {
        Category::factory()->create(['name' => 'Sembako']);

        $response = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => 'Sembako',
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama kategori sudah digunakan, silakan gunakan nama lain.']);
    }

    public function test_category_can_update_with_own_existing_name(): void
    {
        $category = Category::factory()->create(['name' => 'Bahan Kue']);

        $response = $this->actingAs($this->admin)->put(route('categories.update', $category), [
            'name' => 'Bahan Kue',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Bahan Kue']);
    }

    public function test_category_update_with_invalid_name_is_rejected(): void
    {
        $category = Category::factory()->create(['name' => 'Kategori Asli']);

        $response = $this->actingAs($this->admin)->put(route('categories.update', $category), [
            'name' => 'Kategori123',
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama kategori hanya boleh berisi huruf dan spasi.']);
    }
}
