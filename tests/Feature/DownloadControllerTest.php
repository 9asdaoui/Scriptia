<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Download;
use App\Models\Ebook;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DownloadControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'CategorySeeder']);
        Storage::fake('local');
    }

    public function test_download_requires_authentication(): void
    {
        $download = Download::factory()->create();
        
        $response = $this->get(route('download.file', $download->download_token));
        
        $response->assertRedirect(route('login'));
    }

    public function test_download_denies_access_to_other_users_files(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        $download = Download::factory()->create([
            'user_id' => $user2->id,
        ]);
        
        $response = $this->actingAs($user1)
                        ->get(route('download.file', $download->download_token));
        
        $response->assertStatus(403);
    }

    public function test_download_fails_when_limit_exceeded(): void
    {
        $user = User::factory()->create();
        $category = Category::first();
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'file_path' => 'test-ebook.pdf',
        ]);
        
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        
        $download = Download::factory()->create([
            'user_id' => $user->id,
            'ebook_id' => $ebook->id,
            'order_id' => $order->id,
            'downloads_count' => 5, // At limit
            'max_downloads' => 5,
        ]);
        
        $response = $this->actingAs($user)
                        ->get(route('download.file', $download->download_token));
        
        $response->assertRedirect(route('library.index'))
                 ->assertSessionHas('error', 'Download limit exceeded or link expired.');
    }

    public function test_download_fails_when_expired(): void
    {
        $user = User::factory()->create();
        $category = Category::first();
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'file_path' => 'test-ebook.pdf',
        ]);
        
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        
        $download = Download::factory()->create([
            'user_id' => $user->id,
            'ebook_id' => $ebook->id,
            'order_id' => $order->id,
            'downloads_count' => 2,
            'max_downloads' => 5,
            'expires_at' => now()->subDay(), // Expired
        ]);
        
        $response = $this->actingAs($user)
                        ->get(route('download.file', $download->download_token));
        
        $response->assertRedirect(route('library.index'))
                 ->assertSessionHas('error', 'Download limit exceeded or link expired.');
    }

    public function test_download_fails_when_file_not_found(): void
    {
        $user = User::factory()->create();
        $category = Category::first();
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'file_path' => 'non-existent-file.pdf',
        ]);
        
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        
        $download = Download::factory()->create([
            'user_id' => $user->id,
            'ebook_id' => $ebook->id,
            'order_id' => $order->id,
            'downloads_count' => 1,
            'max_downloads' => 5,
            'expires_at' => now()->addMonth(),
        ]);
        
        $response = $this->actingAs($user)
                        ->get(route('download.file', $download->download_token));
        
        $response->assertRedirect(route('library.index'))
                 ->assertSessionHas('error', 'File not found. Please contact support.');
    }

    public function test_successful_download_increments_counter(): void
    {
        $user = User::factory()->create();
        $category = Category::first();
        
        // Create a fake file
        Storage::put('test-ebook.pdf', 'Test PDF content');
        
        $ebook = Ebook::factory()->create([
            'category_id' => $category->id,
            'file_path' => 'test-ebook.pdf',
        ]);
        
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        
        $download = Download::factory()->create([
            'user_id' => $user->id,
            'ebook_id' => $ebook->id,
            'order_id' => $order->id,
            'downloads_count' => 2,
            'max_downloads' => 5,
            'expires_at' => now()->addMonth(),
        ]);
        
        $response = $this->actingAs($user)
                        ->get(route('download.file', $download->download_token));
        
        $response->assertStatus(200);
        
        // Check that download count was incremented
        $download->refresh();
        $this->assertEquals(3, $download->downloads_count);
        $this->assertNotNull($download->last_downloaded_at);
    }
}
