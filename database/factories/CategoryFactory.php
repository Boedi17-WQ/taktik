<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'Makanan', 'Minuman', 'Snack', 'Sembako', 'Pakaian', 'Aksesoris', 'Elektronik', 'Peralatan Rumah'
            ]),
        ];
    }
}
