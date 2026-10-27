<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name('id_ID'),
            'phone' => $this->faker->phoneNumber('id_ID'),
            'email' => $this->faker->unique()->safeEmail(),
            'address' => $this->faker->address('id_ID'),
            'registered_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
