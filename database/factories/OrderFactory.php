<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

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
            'user_id' => \App\Models\User::factory(),
            'order_number' => 'ORD-' . $this->faker->unique()->numerify('######'),
            'total_amount' => $this->faker->randomFloat(2, 10, 200),
            'payment_status' => $this->faker->randomElement(['pending', 'completed', 'failed', 'refunded']),
            'payment_method' => $this->faker->randomElement(['stripe', 'paypal']),
            'payment_id' => $this->faker->optional()->uuid(),
            'stripe_payment_intent_id' => $this->faker->optional()->regexify('pi_[A-Za-z0-9]{24}'),
            'paypal_order_id' => $this->faker->optional()->regexify('[A-Z0-9]{17}'),
            'billing_email' => $this->faker->email(),
            'billing_name' => $this->faker->name(),
        ];
    }

    public function completed()
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => 'completed',
        ]);
    }

    public function pending()
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => 'pending',
        ]);
    }
}
