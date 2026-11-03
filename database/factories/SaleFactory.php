<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = $this->faker->numberBetween(15000, 250000);
        $discount = 0;
        $total = $subtotal - $discount;

        return [
            'invoice_number' => 'INV-'.date('Ymd').'-'.strtoupper($this->faker->bothify('##??')),
            'customer_id' => Customer::factory(),
            'user_id' => User::factory(),
            'sale_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total_amount' => $total,
            'paid_amount' => $total,
            'change_amount' => 0,
            'payment_status' => 'Lunas',
            'payment_method' => 'Tunai',
        ];
    }
}
