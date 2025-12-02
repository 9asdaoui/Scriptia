<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BlogControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'CategorySeeder']);
    }

    public function test_blog_index_loads_successfully(): void
    {
        $response = $this->get(route('blog.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('customer.blog');
    }

    public function test_blog_index_displays_published_posts(): void
    {
        $category = Category::first();
        $author = User::factory()->create();
        
        $publishedPost = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now(),
        ]);
        
        $unpublishedPost = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'is_published' => false,
            'published_at' => null,
        ]);

        $response = $this->get(route('blog.index'));
        
        $response->assertStatus(200);
        $response->assertSee($publishedPost->title);
        $response->assertDontSee($unpublishedPost->title);
    }

    public function test_blog_search_functionality(): void
    {
        $category = Category::first();
        $author = User::factory()->create();
        
        $post1 = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'title' => 'Laravel Tips and Tricks',
            'is_published' => true,
            'published_at' => now(),
        ]);
        
        $post2 = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'title' => 'PHP Best Practices',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('blog.index', ['search' => 'Laravel']));
        
        $response->assertStatus(200);
        $response->assertSee($post1->title);
        $response->assertDontSee($post2->title);
    }

    public function test_blog_category_filter(): void
    {
        $category1 = Category::first();
        $category2 = Category::skip(1)->first();
        $author = User::factory()->create();
        
        $post1 = BlogPost::factory()->create([
            'category_id' => $category1->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now(),
        ]);
        
        $post2 = BlogPost::factory()->create([
            'category_id' => $category2->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('blog.index', ['category' => $category1->id]));
        
        $response->assertStatus(200);
        $response->assertSee($post1->title);
        $response->assertDontSee($post2->title);
    }

    public function test_blog_show_displays_published_post(): void
    {
        $category = Category::first();
        $author = User::factory()->create();
        
        $post = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('blog.show', $post->slug));
        
        $response->assertStatus(200);
        $response->assertViewIs('customer.blog-post');
        $response->assertSee($post->title);
        // Check for content by testing a portion of it (without HTML tags)
        $firstSentence = explode('.', strip_tags($post->content))[0] . '.';
        $response->assertSee($firstSentence);
        $response->assertSee($author->name);
    }

    public function test_blog_show_returns_404_for_unpublished_post(): void
    {
        $category = Category::first();
        $author = User::factory()->create();
        
        $post = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'is_published' => false,
            'published_at' => null,
        ]);

        $response = $this->get(route('blog.show', $post->slug));
        
        $response->assertStatus(404);
    }

    public function test_blog_show_displays_related_posts(): void
    {
        $category = Category::first();
        $author = User::factory()->create();
        
        $mainPost = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now(),
        ]);
        
        $relatedPost = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
        
        $unrelatedPost = BlogPost::factory()->create([
            'category_id' => Category::skip(1)->first()->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get(route('blog.show', $mainPost->slug));
        
        $response->assertStatus(200);
        $response->assertSee($relatedPost->title);
        $response->assertDontSee($unrelatedPost->title);
    }

    public function test_blog_show_displays_related_ebooks(): void
    {
        $category = Category::first();
        $author = User::factory()->create();
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        
        $post = BlogPost::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now(),
        ]);
        
        $post->ebooks()->attach($ebook->id);

        $response = $this->get(route('blog.show', $post->slug));
        
        $response->assertStatus(200);
        $response->assertSee($ebook->title);
    }

    public function test_blog_pagination_works(): void
    {
        $category = Category::first();
        $author = User::factory()->create();
        
        // Create 15 blog posts for pagination testing
        for ($i = 0; $i < 15; $i++) {
            BlogPost::factory()->create([
                'category_id' => $category->id,
                'author_id' => $author->id,
                'is_published' => true,
                'published_at' => now()->subDays($i),
            ]);
        }

        $response = $this->get(route('blog.index'));
        
        $response->assertStatus(200);
        $response->assertViewHas('posts');
        
        $posts = $response->viewData('posts');
        $this->assertEquals(10, $posts->perPage()); // Default pagination
        $this->assertEquals(15, $posts->total());
    }
}
