<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Ebook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $admin;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create([
            'is_admin' => true,
        ]);

        // Create regular user
        $this->user = User::factory()->create([
            'is_admin' => false,
        ]);
    }

    public function test_categories_index_requires_authentication(): void
    {
        $response = $this->get(route('admin.categories.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_categories_index_requires_admin_privileges(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.categories.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_view_categories_index(): void
    {
        Category::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.categories.index'));
        
        $response->assertOk();
        $response->assertViewIs('admin.categories.index');
        $response->assertViewHas('categories');
    }

    public function test_admin_can_search_categories(): void
    {
        $category1 = Category::factory()->create(['name' => 'Science Fiction']);
        $category2 = Category::factory()->create(['name' => 'Romance']);
        $category3 = Category::factory()->create(['name' => 'Technology']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['search' => 'Science']));

        $response->assertOk();
        $response->assertSee('Science Fiction');
        $response->assertDontSee('Romance');
        $response->assertDontSee('Technology');
    }

    public function test_admin_can_filter_categories_by_status(): void
    {
        $activeCategory = Category::factory()->create([
            'name' => 'ActiveTestCategory',
            'is_active' => true
        ]);
        $inactiveCategory = Category::factory()->create([
            'name' => 'InactiveTestCategory',
            'is_active' => false
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['status' => 'active']));

        $response->assertOk();
        $response->assertSee($activeCategory->name);
        $response->assertDontSee($inactiveCategory->name);
    }

    public function test_admin_can_view_category_create_form(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.categories.create'));
        
        $response->assertOk();
        $response->assertViewIs('admin.categories.create');
    }

    public function test_admin_can_create_category(): void
    {
        $categoryData = [
            'name' => 'New Category',
            'description' => 'A test category for testing purposes.',
            'is_active' => '1'
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.categories.store'), $categoryData);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => 'New Category',
            'slug' => 'new-category',
            'description' => 'A test category for testing purposes.',
            'is_active' => true
        ]);
    }

    public function test_admin_can_view_category_details(): void
    {
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->admin)->get(route('admin.categories.show', $category));

        $response->assertOk();
        $response->assertViewIs('admin.categories.show');
        $response->assertViewHas(['category', 'stats']);
        $response->assertSee($category->name);
    }

    public function test_admin_can_view_category_edit_form(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.categories.edit', $category));

        $response->assertOk();
        $response->assertViewIs('admin.categories.edit');
        $response->assertViewHas('category');
        $response->assertSee($category->name);
    }

    public function test_admin_can_update_category(): void
    {
        $category = Category::factory()->create([
            'name' => 'Original Name',
            'description' => 'Original description',
            'is_active' => true
        ]);

        $updateData = [
            'name' => 'Updated Name',
            'description' => 'Updated description',
            'is_active' => '0'
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category), $updateData);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Name',
            'slug' => 'updated-name',
            'description' => 'Updated description',
            'is_active' => false
        ]);
    }

    public function test_admin_cannot_delete_category_with_ebooks(): void
    {
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_delete_category_without_ebooks(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_non_admin_users_cannot_access_admin_category_routes(): void
    {
        $category = Category::factory()->create();

        $routes = [
            ['GET', route('admin.categories.index')],
            ['GET', route('admin.categories.create')],
            ['POST', route('admin.categories.store')],
            ['GET', route('admin.categories.show', $category)],
            ['GET', route('admin.categories.edit', $category)],
            ['PUT', route('admin.categories.update', $category)],
            ['DELETE', route('admin.categories.destroy', $category)],
        ];

        foreach ($routes as [$method, $route]) {
            $response = $this->actingAs($this->user)->call($method, $route);
            $response->assertForbidden();
        }
    }

    public function test_category_creation_validates_required_fields(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), []);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_category_creation_validates_unique_name(): void
    {
        $existingCategory = Category::factory()->create(['name' => 'Existing Category']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Existing Category',
                'is_active' => true
            ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_category_slug_generation_works_correctly(): void
    {
        $categoryData = [
            'name' => 'Test Category Name',
            'description' => 'Test description',
            'is_active' => '1'
        ];

        $this->actingAs($this->admin)->post(route('admin.categories.store'), $categoryData);

        $this->assertDatabaseHas('categories', [
            'name' => 'Test Category Name',
            'slug' => 'test-category-name'
        ]);
    }

    public function test_duplicate_slug_handling(): void
    {
        // Create first category
        $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'Test Category',
            'is_active' => '1'
        ]);

        // Create second category with similar name that would generate same slug
        $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'Test-Category', // This would normally generate same slug
            'is_active' => '1'
        ]);

        $this->assertDatabaseHas('categories', ['slug' => 'test-category']);
        $this->assertDatabaseHas('categories', ['slug' => 'test-category-1']);
    }

    public function test_category_statistics_are_calculated_correctly(): void
    {
        $category = Category::factory()->create();
        
        // Create some ebooks for this category
        $activeEbooks = Ebook::factory()->count(3)->create([
            'category_id' => $category->id,
            'is_active' => true
        ]);
        
        $inactiveEbook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => false
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.categories.show', $category));

        $response->assertOk();
        $stats = $response->viewData('stats');
        
        $this->assertEquals(4, $stats['total_ebooks']);
        $this->assertEquals(3, $stats['active_ebooks']);
    }
}