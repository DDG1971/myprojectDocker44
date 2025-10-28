<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Customer;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::inRandomOrder()->first()->id,
            'number' => strtoupper(Str::random(6)),
            'catalog_colors' => $this->faker->randomElement(['RAL', 'NCS S', 'WCP']),
            'number_colors' => $this->faker->hexColor(),
            'height' => $this->faker->numberBetween(300, 2400),
            'width' => $this->faker->numberBetween(200, 1200),
            'amt' => $this->faker->numberBetween(1, 10),
        ];
    }
}
