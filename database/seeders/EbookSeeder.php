<?php

namespace Database\Seeders;

use App\Models\Ebook;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EbookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        
        $ebooks = [
            [
                'title' => 'The Art of Clean Code',
                'author' => 'Robert C. Martin',
                'description' => 'A comprehensive guide to writing maintainable, readable, and efficient code that stands the test of time.',
                'price' => 29.99,
                'category' => 'Technology',
                'featured' => true,
                'file_path' => 'ebooks/clean-code.pdf',
                'pages' => 464,
            ],
            [
                'title' => 'Digital Marketing Mastery',
                'author' => 'Sarah Johnson',
                'description' => 'Master the fundamentals of digital marketing in the modern age with practical strategies and real-world examples.',
                'price' => 24.99,
                'category' => 'Business',
                'featured' => true,
                'file_path' => 'ebooks/digital-marketing.pdf',
                'pages' => 320,
            ],
            [
                'title' => 'The Science of Happiness',
                'author' => 'Dr. Emily Chen',
                'description' => 'Explore the scientific research behind happiness and learn evidence-based techniques for a fulfilling life.',
                'price' => 19.99,
                'category' => 'Self-Help',
                'featured' => false,
                'file_path' => 'ebooks/science-happiness.pdf',
                'pages' => 280,
            ],
            [
                'title' => 'Modern Web Development',
                'author' => 'Alex Rodriguez',
                'description' => 'Learn modern web development with React, Node.js, and other cutting-edge technologies.',
                'price' => 34.99,
                'category' => 'Technology',
                'featured' => true,
                'file_path' => 'ebooks/modern-web-dev.pdf',
                'pages' => 520,
            ],
            [
                'title' => 'Creative Design Thinking',
                'author' => 'Maria Santos',
                'description' => 'Unleash your creativity with proven design thinking methodologies and innovative problem-solving approaches.',
                'price' => 22.99,
                'category' => 'Art & Design',
                'featured' => false,
                'file_path' => 'ebooks/design-thinking.pdf',
                'pages' => 240,
            ],
            [
                'title' => 'The Entrepreneur\'s Journey',
                'author' => 'Michael Thompson',
                'description' => 'A practical guide to starting and scaling a successful business in today\'s competitive market.',
                'price' => 27.99,
                'category' => 'Business',
                'featured' => true,
                'file_path' => 'ebooks/entrepreneur-journey.pdf',
                'pages' => 380,
            ],
        ];

        foreach ($ebooks as $ebookData) {
            $category = $categories->where('name', $ebookData['category'])->first();
            
            Ebook::create([
                'title' => $ebookData['title'],
                'slug' => Str::slug($ebookData['title']),
                'description' => $ebookData['description'],
                'author' => $ebookData['author'],
                'price' => $ebookData['price'],
                'category_id' => $category ? $category->id : 1,
                'file_path' => $ebookData['file_path'],
                'pages' => $ebookData['pages'],
                'is_active' => true,
                'featured' => $ebookData['featured'],
            ]);
        }
    }
}
