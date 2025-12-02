<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ebook;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EbookControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'CategorySeeder']);
    }

    public function test_ebook_index_loads_successfully(): void
    {
        $response = $this->get(route('ebooks.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('customer.ebook-catalog');
    }

    public function test_ebook_index_displays_active_ebooks(): void
    {
        $category = Category::first();
        
        $activeEbook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        
        $inactiveEbook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        $response = $this->get(route('ebooks.index'));
        
        $response->assertStatus(200);
        $response->assertSee($activeEbook->title);
        $response->assertDontSee($inactiveEbook->title);
    }

    public function test_ebook_search_functionality(): void
    {
        $category = Category::first();
        
        $ebook1 = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'Laravel for Beginners',
            'is_active' => true,
        ]);
        
        $ebook2 = Ebook::factory()->create([
            'category_id' => $category->id,
            'title' => 'PHP Advanced Concepts',
            'is_active' => true,
        ]);

        $response = $this->get(route('ebooks.index', ['search' => 'Laravel']));
        
        $response->assertStatus(200);
        $response->assertSee($ebook1->title);
        $response->assertDontSee($ebook2->title);
    }

    public function test_ebook_show_displays_active_ebook(): void
    {
        $category = Category::first();
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $response = $this->get(route('ebooks.show', $ebook->slug));
        
        $response->assertStatus(200);
        $response->assertViewIs('customer.ebook-details');
        $response->assertSee($ebook->title);
        $response->assertSee($ebook->author);
    }

    public function test_ebook_show_returns_404_for_inactive_ebook(): void
    {
        $category = Category::first();
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        $response = $this->get(route('ebooks.show', $ebook->slug));
        
        $response->assertStatus(404);
    }
}
