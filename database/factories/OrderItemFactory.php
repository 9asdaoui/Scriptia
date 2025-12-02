<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = $this->faker->randomFloat(2, 5, 50);
        return [
            'order_id' => \App\Models\Order::factory(),
            'ebook_id' => \App\Models\Ebook::factory(),
            'quantity' => 1,
            'price' => $price,
        ];
    }
}
