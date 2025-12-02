<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ebook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'CategorySeeder']);
    }

    public function test_cart_index_loads_successfully(): void
    {
        $response = $this->get(route('cart.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('customer.cart');
    }

    public function test_cart_index_displays_empty_cart(): void
    {
        $response = $this->get(route('cart.index'));
        
        $response->assertStatus(200);
        $response->assertViewHas('total', 0);
        $response->assertViewHas('cartItems', []);
    }

    public function test_cart_index_displays_cart_items(): void
    {
        $category = Category::first();
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'price' => 25.99,
        ]);
        
        Session::put('cart', [$ebook->id => 1]);
        
        $response = $this->get(route('cart.index'));
        
        $response->assertStatus(200);
        $response->assertSee($ebook->title);
        $response->assertSee('$25.99');
    }

    public function test_add_to_cart_successfully(): void
    {
        $category = Category::first();
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        
        $response = $this->postJson(route('cart.add', $ebook));
        
        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Product added to cart',
                     'cartCount' => 1,
                 ]);
        
        $this->assertEquals(1, Session::get('cart')[$ebook->id]);
    }

    public function test_add_inactive_ebook_to_cart_fails(): void
    {
        $category = Category::first();
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);
        
        $response = $this->postJson(route('cart.add', $ebook));
        
        $response->assertStatus(400)
                 ->assertJson(['error' => 'Product not available']);
    }

    public function test_update_cart_item_quantity(): void
    {
        $category = Category::first();
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        
        Session::put('cart', [$ebook->id => 1]);
        
        $response = $this->patch(route('cart.update', $ebook), ['quantity' => 3]);
        
        $response->assertRedirect(route('cart.index'));
        $this->assertEquals(3, Session::get('cart')[$ebook->id]);
    }

    public function test_remove_item_from_cart(): void
    {
        $category = Category::first();
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        
        Session::put('cart', [$ebook->id => 2]);
        
        $response = $this->delete(route('cart.remove', $ebook));
        
        $response->assertRedirect(route('cart.index'));
        $this->assertArrayNotHasKey($ebook->id, Session::get('cart', []));
    }

    public function test_cart_calculates_total_correctly(): void
    {
        $category = Category::first();
        $ebook1 = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'price' => 19.99,
        ]);
        $ebook2 = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'price' => 29.99,
        ]);
        
        Session::put('cart', [$ebook1->id => 1, $ebook2->id => 2]);
        
        $response = $this->get(route('cart.index'));
        
        $response->assertStatus(200);
        // Total should be 19.99 + (29.99 * 2) = 79.97
        $response->assertViewHas('total', 79.97);
    }
}
