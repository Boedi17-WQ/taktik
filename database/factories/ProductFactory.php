<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $price = $this->faker->numberBetween(5000, 150000);
        $costPrice = (int) round($price * 0.75);

        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->words(3, true),
            'unit' => 'Pcs',
            'price' => $price,
            'cost_price' => $costPrice,
            'stock' => $this->faker->numberBetween(0, 100),
            'minimum_stock' => $this->faker->numberBetween(5, 20),
            'description' => $this->faker->sentence(),
        ];
    }
}
