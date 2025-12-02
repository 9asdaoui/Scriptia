<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Ebook;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $user;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->user = User::factory()->create(['is_admin' => false]);
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $response = $this->get(route('admin.dashboard'));
        
        $response->assertRedirect(route('login'));
    }

    public function test_admin_dashboard_requires_admin_privileges(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.dashboard'));
        
        $response->assertStatus(403);
    }

    public function test_admin_dashboard_loads_successfully_for_admin(): void
    {
        // Create some test data
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create(['category_id' => $category->id]);
        $order = Order::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        
        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
        $response->assertSee('Dashboard Overview');
        $response->assertSee('Total Revenue');
        $response->assertSee('Total Orders');
        $response->assertSee('Total Users');
        $response->assertSee('Total E-books');
    }

    public function test_admin_can_view_ebooks_index(): void
    {
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'Test E-book',
            'author' => 'Test Author'
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.ebooks.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('admin.ebooks.index');
        $response->assertSee('Test E-book');
        $response->assertSee('Test Author');
        $response->assertSee($category->name);
    }

    public function test_admin_can_search_ebooks(): void
    {
        $category = Category::factory()->create();
        $ebook1 = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'Laravel Advanced Techniques',
            'author' => 'John Doe'
        ]);
        $ebook2 = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'React Development',
            'author' => 'Jane Smith'
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.ebooks.index', ['search' => 'Laravel']));
        
        $response->assertStatus(200);
        $response->assertSee('Laravel Advanced Techniques');
        $response->assertDontSee('React Development');
    }

    public function test_admin_can_filter_ebooks_by_category(): void
    {
        $category1 = Category::factory()->create(['name' => 'Programming']);
        $category2 = Category::factory()->create(['name' => 'Design']);
        
        $ebook1 = Ebook::factory()->create([
            'category_id' => $category1->id,
            'title' => 'Programming Book'
        ]);
        $ebook2 = Ebook::factory()->create([
            'category_id' => $category2->id,
            'title' => 'Design Book'
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.ebooks.index', ['category_id' => $category1->id]));
        
        $response->assertStatus(200);
        $response->assertSee('Programming Book');
        $response->assertDontSee('Design Book');
    }

    public function test_admin_can_filter_ebooks_by_status(): void
    {
        $category = Category::factory()->create();
        $activeEbook = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'Active Book',
            'is_active' => true
        ]);
        $inactiveEbook = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'Inactive Book',
            'is_active' => false
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.ebooks.index', ['status' => 'active']));
        
        $response->assertStatus(200);
        $response->assertSee('Active Book');
        $response->assertDontSee('Inactive Book');
    }

    public function test_admin_can_view_ebook_create_form(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.ebooks.create'));
        
        $response->assertStatus(200);
        $response->assertViewIs('admin.ebooks.create');
        $response->assertSee($category->name);
    }

    public function test_admin_can_create_ebook(): void
    {
        Storage::fake('public');
        Storage::fake('private');

        $category = Category::factory()->create();

        $coverImage = UploadedFile::fake()->image('cover.jpg', 600, 800);
        $pdfFile = UploadedFile::fake()->create('ebook.pdf', 1000, 'application/pdf');

        $ebookData = [
            'title' => 'New Test E-book',
            'author' => 'Test Author',
            'description' => 'A comprehensive test e-book for testing purposes.',
            'price' => 29.99,
            'category_id' => $category->id,
            'cover_image' => $coverImage,
            'pdf_file' => $pdfFile,
            'preview_text' => 'This is a preview of the e-book content.',
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.ebooks.store'), $ebookData);
        
        $response->assertRedirect(route('admin.ebooks.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('ebooks', [
            'title' => 'New Test E-book',
            'author' => 'Test Author',
            'price' => 29.99,
            'category_id' => $category->id,
            'is_active' => true
        ]);

        // Check files were stored
        $ebook = Ebook::where('title', 'New Test E-book')->first();
        $this->assertNotNull($ebook->cover_image);
        $this->assertNotNull($ebook->file_path);
        Storage::disk('public')->assertExists($ebook->cover_image);
        Storage::disk('private')->assertExists($ebook->file_path);
    }

    public function test_admin_can_view_ebook_details(): void
    {
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'Test E-book Details'
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.ebooks.show', $ebook));
        
        $response->assertStatus(200);
        $response->assertViewIs('admin.ebooks.show');
        $response->assertSee('Test E-book Details');
    }

    public function test_admin_can_view_ebook_edit_form(): void
    {
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->admin)->get(route('admin.ebooks.edit', $ebook));
        
        $response->assertStatus(200);
        $response->assertViewIs('admin.ebooks.edit');
        $response->assertSee($ebook->title);
        $response->assertSee($category->name);
    }

    public function test_admin_can_update_ebook(): void
    {
        $category = Category::factory()->create();
        $newCategory = Category::factory()->create(['name' => 'New Category']);
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'Original Title',
            'price' => 19.99
        ]);

        $updateData = [
            'title' => 'Updated Title',
            'author' => $ebook->author,
            'description' => $ebook->description,
            'price' => 39.99,
            'category_id' => $newCategory->id,
            'preview_text' => $ebook->preview_text,
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.ebooks.update', $ebook), $updateData);
        
        $response->assertRedirect(route('admin.ebooks.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('ebooks', [
            'id' => $ebook->id,
            'title' => 'Updated Title',
            'price' => 39.99,
            'category_id' => $newCategory->id
        ]);
    }

    public function test_admin_cannot_delete_ebook_with_orders(): void
    {
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create(['category_id' => $category->id]);
        
        // Create an order with this ebook
        $order = Order::factory()->create(['user_id' => $this->user->id]);
        $order->orderItems()->create([
            'ebook_id' => $ebook->id,
            'quantity' => 1,
            'price' => $ebook->price
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.ebooks.destroy', $ebook));
        
        $response->assertRedirect(route('admin.ebooks.index'));
        $response->assertSessionHas('error');
        
        // Ebook should still exist
        $this->assertDatabaseHas('ebooks', ['id' => $ebook->id]);
    }

    public function test_admin_can_delete_ebook_without_orders(): void
    {
        Storage::fake('public');
        Storage::fake('private');

        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->admin)->delete(route('admin.ebooks.destroy', $ebook));
        
        $response->assertRedirect(route('admin.ebooks.index'));
        $response->assertSessionHas('success');
        
        // Ebook should be deleted
        $this->assertDatabaseMissing('ebooks', ['id' => $ebook->id]);
    }

    public function test_non_admin_users_cannot_access_admin_ebook_routes(): void
    {
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create(['category_id' => $category->id]);

        // Test various admin routes
        $routes = [
            'GET' => [
                route('admin.ebooks.index'),
                route('admin.ebooks.create'),
                route('admin.ebooks.show', $ebook),
                route('admin.ebooks.edit', $ebook),
            ],
            'POST' => [
                route('admin.ebooks.store'),
            ],
            'PUT' => [
                route('admin.ebooks.update', $ebook),
            ],
            'DELETE' => [
                route('admin.ebooks.destroy', $ebook),
            ]
        ];

        foreach ($routes as $method => $routeList) {
            foreach ($routeList as $route) {
                $response = $this->actingAs($this->user)->{strtolower($method)}($route, [
                    'title' => 'Test',
                    'author' => 'Test',
                    'description' => 'Test',
                    'price' => 10,
                    'category_id' => $category->id
                ]);
                
                $response->assertStatus(403);
            }
        }
    }

    public function test_ebook_creation_validates_required_fields(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.ebooks.store'), []);
        
        $response->assertSessionHasErrors(['title', 'author', 'description', 'price', 'category_id', 'pdf_file']);
    }

    public function test_ebook_creation_validates_file_types(): void
    {
        Storage::fake('public');
        Storage::fake('private');

        $category = Category::factory()->create();
        
        $invalidImage = UploadedFile::fake()->create('invalid.txt', 100, 'text/plain');
        $invalidPdf = UploadedFile::fake()->create('invalid.jpg', 100, 'image/jpeg');

        $ebookData = [
            'title' => 'Test E-book',
            'author' => 'Test Author',
            'description' => 'Test description',
            'price' => 29.99,
            'category_id' => $category->id,
            'cover_image' => $invalidImage,
            'pdf_file' => $invalidPdf,
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.ebooks.store'), $ebookData);
        
        $response->assertSessionHasErrors(['cover_image', 'pdf_file']);
    }
}