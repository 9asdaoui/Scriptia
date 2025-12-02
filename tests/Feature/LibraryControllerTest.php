<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Download;
use App\Models\Ebook;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LibraryControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'CategorySeeder']);
    }

    public function test_library_index_requires_authentication(): void
    {
        $response = $this->get(route('library.index'));
        
        $response->assertRedirect(route('login'));
    }

    public function test_library_index_loads_successfully_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get(route('library.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('customer.library');
    }

    public function test_library_displays_user_downloads(): void
    {
        $user = User::factory()->create();
        $category = Category::first();
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
        ]);
        
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        
        $download = Download::factory()->create([
            'user_id' => $user->id,
            'ebook_id' => $ebook->id,
            'order_id' => $order->id,
        ]);
        
        $response = $this->actingAs($user)->get(route('library.index'));
        
        $response->assertStatus(200);
        $response->assertSee($ebook->title);
    }

    public function test_library_does_not_display_other_users_downloads(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $category = Category::first();
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
        ]);
        
        $order = Order::factory()->create([
            'user_id' => $user2->id,
        ]);
        
        $download = Download::factory()->create([
            'user_id' => $user2->id,
            'ebook_id' => $ebook->id,
            'order_id' => $order->id,
        ]);
        
        $response = $this->actingAs($user1)->get(route('library.index'));
        
        $response->assertStatus(200);
        $response->assertDontSee($ebook->title);
    }

    public function test_library_pagination_works(): void
    {
        $user = User::factory()->create();
        $category = Category::first();
        
        // Create 15 downloads for pagination testing
        for ($i = 0; $i < 15; $i++) {
            $ebook = Ebook::factory()->create([
                'category_id' => $category->id,
            ]);
            
            $order = Order::factory()->create([
                'user_id' => $user->id,
            ]);
            
            Download::factory()->create([
                'user_id' => $user->id,
                'ebook_id' => $ebook->id,
                'order_id' => $order->id,
            ]);
        }
        
        $response = $this->actingAs($user)->get(route('library.index'));
        
        $response->assertStatus(200);
        $response->assertViewHas('downloads');
        
        $downloads = $response->viewData('downloads');
        $this->assertEquals(10, $downloads->perPage()); // Default pagination
        $this->assertEquals(15, $downloads->total());
    }
}
