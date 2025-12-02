<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'CategorySeeder']);
    }

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertViewIs('welcome');
    }

    public function test_home_page_displays_featured_ebooks(): void
    {
        $category = Category::first();
        
        $featuredEbook = Ebook::factory()->create([
            'category_id' => $category->id,
            'featured' => true,
            'is_active' => true,
        ]);

        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee($featuredEbook->title);
        $response->assertSee($featuredEbook->author);
        $response->assertSee('$' . $featuredEbook->price);
    }

    public function test_home_page_displays_recent_ebooks(): void
    {
        $category = Category::first();
        
        $recentEbook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'created_at' => now(),
        ]);

        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee($recentEbook->title);
    }

    public function test_home_page_displays_recent_blog_posts(): void
    {
        $category = Category::first();
        $author = User::factory()->create();
        
        $blogPost = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee($blogPost->title);
        $response->assertSee($blogPost->excerpt);
    }

    public function test_home_page_shows_different_cta_for_guests_and_authenticated_users(): void
    {
        // Test for guest users
        $response = $this->get('/');
        $response->assertSee('Get Started');
        
        // Test for authenticated users
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/');
        $response->assertDontSee('Get Started');
        $response->assertSee('Browse E-books');
    }
}
