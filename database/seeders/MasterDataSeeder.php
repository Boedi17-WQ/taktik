<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Check if categories exist to prevent duplication
        if (Category::count() === 0) {
            $categories = ['Makanan', 'Minuman', 'Snack', 'Sembako', 'Lain-lain'];
            foreach ($categories as $categoryName) {
                Category::create(['name' => $categoryName]);
            }
        }

        // Generate Products if none exist
        if (Product::count() === 0) {
            $categories = Category::all();
            foreach ($categories as $category) {
                Product::factory(5)->create([
                    'category_id' => $category->id
                ]);
            }
        }

        // Generate Customers
        if (Customer::count() === 0) {
            Customer::factory(15)->create();
        }
    }
}
