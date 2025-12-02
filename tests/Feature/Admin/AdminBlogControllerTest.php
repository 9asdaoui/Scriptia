<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Category;
use App\Models\BlogPost;
use App\Models\Ebook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBlogControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create([
            'is_admin' => true,
            'email' => 'admin@test.com'
        ]);
        
        // Create category for blog posts
        $this->category = Category::factory()->create([
            'name' => 'Technology',
            'slug' => 'technology',
            'is_active' => true
        ]);
    }

    public function test_admin_can_view_blog_index()
    {
        // Create some blog posts
        BlogPost::factory()->count(3)->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.blog.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.blog.index');
        $response->assertViewHas(['blogPosts', 'categories', 'authors', 'stats']);
    }

    public function test_admin_can_view_blog_create_form()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.blog.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.blog.create');
        $response->assertViewHas(['categories', 'authors']);
    }

    public function test_admin_can_create_blog_post()
    {
        Storage::fake('public');

        $blogData = [
            'title' => 'Test Blog Post',
            'excerpt' => 'This is a test excerpt',
            'content' => 'This is the full content of the blog post.',
            'category_id' => $this->category->id,
            'author_id' => $this->admin->id,
            'is_published' => true,
            'meta_title' => 'Test Blog Post - SEO Title',
            'meta_description' => 'This is a test meta description for SEO.'
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.blog.store'), $blogData);

        $response->assertRedirect(route('admin.blog.index'));
        $response->assertSessionHas('success', 'Blog post created successfully!');

        $this->assertDatabaseHas('blog_posts', [
            'title' => 'Test Blog Post',
            'slug' => 'test-blog-post',
            'is_published' => true
        ]);
    }

    public function test_admin_can_create_blog_post_with_image()
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('test-image.jpg', 800, 600);

        $blogData = [
            'title' => 'Test Blog Post with Image',
            'content' => 'This blog post has an image.',
            'category_id' => $this->category->id,
            'author_id' => $this->admin->id,
            'featured_image' => $image,
            'is_published' => false
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.blog.store'), $blogData);

        $response->assertRedirect(route('admin.blog.index'));

        $blogPost = BlogPost::where('title', 'Test Blog Post with Image')->first();
        $this->assertNotNull($blogPost);
        $this->assertNotNull($blogPost->featured_image);
        
        Storage::disk('public')->assertExists($blogPost->featured_image);
    }

    public function test_admin_can_view_blog_post()
    {
        $blogPost = BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.blog.show', $blogPost));

        $response->assertStatus(200);
        $response->assertViewIs('admin.blog.show');
        $response->assertViewHas('blog');
    }

    public function test_admin_can_edit_blog_post()
    {
        $blogPost = BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.blog.edit', $blogPost));

        $response->assertStatus(200);
        $response->assertViewIs('admin.blog.edit');
        $response->assertViewHas(['blog', 'categories', 'authors']);
    }

    public function test_admin_can_update_blog_post()
    {
        $blogPost = BlogPost::factory()->create([
            'title' => 'Original Title',
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'is_published' => false
        ]);

        $updateData = [
            'title' => 'Updated Title',
            'slug' => 'updated-title', 
            'content' => 'Updated content',
            'category_id' => $this->category->id,
            'author_id' => $this->admin->id,
            'is_published' => true,
            '_method' => 'PUT'
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.blog.update', $blogPost), $updateData);

        $response->assertRedirect(route('admin.blog.index'));
        $response->assertSessionHas('success', 'Blog post updated successfully!');

        $blogPost->refresh();
        $this->assertEquals('Updated Title', $blogPost->title);
        $this->assertTrue($blogPost->is_published);
    }

    public function test_admin_can_delete_blog_post()
    {
        $blogPost = BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.blog.destroy', $blogPost));

        $response->assertRedirect(route('admin.blog.index'));
        $response->assertSessionHas('success', 'Blog post deleted successfully!');

        $this->assertDatabaseMissing('blog_posts', ['id' => $blogPost->id]);
    }

    public function test_admin_can_toggle_blog_post_publication()
    {
        $blogPost = BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'is_published' => false
        ]);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.blog.toggle-publish', $blogPost));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $blogPost->refresh();
        $this->assertTrue($blogPost->is_published);
        $this->assertNotNull($blogPost->published_at);
    }

    public function test_admin_can_perform_bulk_actions()
    {
        $blogPosts = BlogPost::factory()->count(3)->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'is_published' => false
        ]);

        $postIds = $blogPosts->pluck('id')->toArray();

        // Test bulk publish
        $response = $this->actingAs($this->admin)
            ->post(route('admin.blog.bulk-action'), [
                'action' => 'publish',
                'blog_posts' => $postIds
            ]);

        $response->assertRedirect(route('admin.blog.index'));
        $response->assertSessionHas('success', 'Selected blog posts published successfully!');

        foreach ($blogPosts as $post) {
            $post->refresh();
            $this->assertTrue($post->is_published);
        }
    }

    public function test_admin_can_export_blog_posts_csv()
    {
        BlogPost::factory()->count(5)->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.blog.export'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('blog_posts_', $response->headers->get('Content-Disposition'));
    }

    public function test_admin_can_filter_blog_posts()
    {
        // Create posts with different statuses
        $publishedPost = BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'is_published' => true,
            'title' => 'Published Post'
        ]);

        $draftPost = BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'is_published' => false,
            'title' => 'Draft Post'
        ]);

        // Filter by published status
        $response = $this->actingAs($this->admin)
            ->get(route('admin.blog.index', ['status' => 'published']));

        $response->assertStatus(200);
        $response->assertSee('Published Post');
        $response->assertDontSee('Draft Post');

        // Filter by search
        $response = $this->actingAs($this->admin)
            ->get(route('admin.blog.index', ['search' => 'Published']));

        $response->assertStatus(200);
        $response->assertSee('Published Post');
        $response->assertDontSee('Draft Post');
    }

    public function test_admin_can_associate_ebooks_with_blog_post()
    {
        $ebook = Ebook::factory()->create();

        $blogData = [
            'title' => 'Test Blog Post with Ebook',
            'content' => 'This blog post is associated with an ebook.',
            'category_id' => $this->category->id,
            'author_id' => $this->admin->id,
            'is_published' => false,
            'ebook_ids' => [$ebook->id]
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.blog.store'), $blogData);

        $response->assertRedirect(route('admin.blog.index'));
        $response->assertSessionHas('success', 'Blog post created successfully!');

        $blogPost = BlogPost::where('title', 'Test Blog Post with Ebook')->first();
        $this->assertNotNull($blogPost);
        $this->assertTrue($blogPost->ebooks->contains($ebook));
    }

    public function test_blog_post_validation_rules()
    {
        // Test required fields
        $response = $this->actingAs($this->admin)
            ->post(route('admin.blog.store'), []);

        $response->assertSessionHasErrors(['title', 'content', 'category_id', 'author_id']);

        // Test unique slug
        $existingPost = BlogPost::factory()->create([
            'slug' => 'existing-slug',
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.blog.store'), [
                'title' => 'New Post',
                'slug' => 'existing-slug',
                'content' => 'Content',
                'category_id' => $this->category->id,
                'author_id' => $this->admin->id
            ]);

        $response->assertSessionHasErrors(['slug']);
    }

    public function test_non_admin_cannot_access_blog_management()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.blog.index'));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_blog_management()
    {
        $response = $this->get(route('admin.blog.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_blog_statistics_calculation()
    {
        // Create posts with different statuses and dates
        BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'is_published' => true,
            'created_at' => now()
        ]);

        BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'is_published' => false,
            'created_at' => now()
        ]);

        BlogPost::factory()->create([
            'author_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'is_published' => true,
            'created_at' => now()->subMonth()
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.blog.index'));

        $response->assertStatus(200);
        
        $stats = $response->viewData('stats');
        $this->assertEquals(3, $stats['total_posts']);
        $this->assertEquals(2, $stats['published_posts']);
        $this->assertEquals(1, $stats['draft_posts']);
        $this->assertEquals(2, $stats['posts_this_month']);
    }
}