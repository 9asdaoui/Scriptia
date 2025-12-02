<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ebook>
 */
class EbookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3);
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'author' => $this->faker->name(),
            'description' => $this->faker->paragraph(3),
            'price' => $this->faker->randomFloat(2, 5, 50),
            'category_id' => \App\Models\Category::factory(),
            'cover_image' => 'covers/default-cover.jpg',
            'file_path' => 'ebooks/sample-ebook.pdf',
            'file_size' => $this->faker->numberBetween(1000000, 10000000),
            'pages' => $this->faker->numberBetween(50, 500),
            'is_active' => true,
            'featured' => $this->faker->boolean(30),
        ];
    }

    public function inactive()
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function featured()
    {
        return $this->state(fn (array $attributes) => [
            'featured' => true,
        ]);
    }
}
