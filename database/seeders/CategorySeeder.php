<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiction', 'description' => 'Novels, short stories, and fictional works'],
            ['name' => 'Non-Fiction', 'description' => 'Educational and factual content'],
            ['name' => 'Technology', 'description' => 'Programming, software development, and tech guides'],
            ['name' => 'Business', 'description' => 'Business strategies, entrepreneurship, and management'],
            ['name' => 'Self-Help', 'description' => 'Personal development and self-improvement'],
            ['name' => 'Science', 'description' => 'Scientific research and discoveries'],
            ['name' => 'History', 'description' => 'Historical events and biographies'],
            ['name' => 'Art & Design', 'description' => 'Creative arts, design principles, and visual arts'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }
    }
}
