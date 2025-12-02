<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Download>
 */
class DownloadFactory extends Factory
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
            'ebook_id' => \App\Models\Ebook::factory(),
            'order_id' => \App\Models\Order::factory(),
            'download_token' => $this->faker->uuid(),
            'downloads_count' => $this->faker->numberBetween(0, 5),
            'max_downloads' => 5,
            'expires_at' => $this->faker->dateTimeBetween('now', '+1 year'),
            'last_downloaded_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    public function expired()
    {
        return $this->state(fn (array $attributes) => [
            'expires_at' => $this->faker->dateTimeBetween('-1 month', '-1 day'),
        ]);
    }

    public function limitReached()
    {
        return $this->state(fn (array $attributes) => [
            'downloads_count' => 5,
            'max_downloads' => 5,
        ]);
    }

    public function fresh()
    {
        return $this->state(fn (array $attributes) => [
            'downloads_count' => 0,
            'last_downloaded_at' => null,
        ]);
    }
}
