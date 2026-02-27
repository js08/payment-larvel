<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'transaction_id' => $this->faker->uuid(),
            'store_id' => \App\Models\Store::factory(),
            'pump_id' => \App\Models\Pump::factory(),
            'amount' => $this->faker->randomFloat(2, 5, 100), // Random price between $5 and $100
            'currency' => 'USD',
            'status' => $this->faker->randomElement(['COMPLETED', 'PENDING', 'FAILED']),
        ];
    }
}
