<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmation;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Download;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class CheckoutControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $ebook;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->category = Category::factory()->create();
        $this->ebook = Ebook::factory()->create([
            'category_id' => $this->category->id,
            'price' => 29.99,
            'is_active' => true,
        ]);
        $this->user = User::factory()->create();
    }

    public function test_checkout_index_requires_authentication(): void
    {
        $response = $this->get(route('checkout.index'));
        
        $response->assertRedirect(route('login'));
    }

    public function test_checkout_index_redirects_when_cart_is_empty(): void
    {
        $response = $this->actingAs($this->user)->get(route('checkout.index'));
        
        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error', 'Your cart is empty.');
    }

    public function test_checkout_index_displays_cart_items(): void
    {
        // Add item to cart
        Session::put('cart', [
            $this->ebook->id => ['quantity' => 2]
        ]);

        $response = $this->actingAs($this->user)->get(route('checkout.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('checkout.index');
        $response->assertSee($this->ebook->title);
        $response->assertSee($this->ebook->author);
        $response->assertSee('$59.98'); // 29.99 * 2
    }

    public function test_checkout_prevents_purchasing_owned_ebooks(): void
    {
        // Create existing download for user
        $order = Order::factory()->create(['user_id' => $this->user->id]);
        Download::factory()->create([
            'user_id' => $this->user->id,
            'ebook_id' => $this->ebook->id,
            'order_id' => $order->id,
        ]);

        // Add same ebook to cart
        Session::put('cart', [
            $this->ebook->id => ['quantity' => 1]
        ]);

        $response = $this->actingAs($this->user)->get(route('checkout.index'));
        
        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');
    }

    public function test_stripe_payment_requires_authentication(): void
    {
        $response = $this->post(route('checkout.stripe'), [
            'stripeToken' => 'tok_test',
            'terms_accepted' => 1,
        ]);
        
        $response->assertRedirect(route('login'));
    }

    public function test_stripe_payment_validation(): void
    {
        $response = $this->actingAs($this->user)->post(route('checkout.stripe'), []);
        
        $response->assertSessionHasErrors(['stripeToken', 'terms_accepted']);
    }

    public function test_stripe_payment_fails_with_empty_cart(): void
    {
        $response = $this->actingAs($this->user)->post(route('checkout.stripe'), [
            'stripeToken' => 'tok_test',
            'terms_accepted' => 1,
        ]);
        
        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error', 'Cart is empty');
    }

    public function test_successful_stripe_payment_creates_order_and_downloads(): void
    {
        $this->markTestSkipped('Stripe integration test skipped - requires valid API key and proper mocking setup');
        
        Mail::fake();
        
        // Add item to cart
        Session::put('cart', [
            $this->ebook->id => ['quantity' => 1]
        ]);

        $response = $this->actingAs($this->user)->post(route('checkout.stripe'), [
            'stripeToken' => 'tok_visa',
            'terms_accepted' => 1,
        ]);
        
        // Should redirect to success page
        $this->assertTrue($response->isRedirect());
        $this->assertStringContainsString('checkout/success', $response->getTargetUrl());
        
        // Check order was created
        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'total_amount' => 29.99,
            'payment_method' => 'stripe',
            'payment_status' => 'completed',
        ]);

        // Check order item was created
        $order = Order::where('user_id', $this->user->id)->first();
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'ebook_id' => $this->ebook->id,
            'quantity' => 1,
            'price' => 29.99,
        ]);

        // Check download was created
        $this->assertDatabaseHas('downloads', [
            'user_id' => $this->user->id,
            'ebook_id' => $this->ebook->id,
            'order_id' => $order->id,
            'downloads_count' => 0,
            'max_downloads' => 5,
        ]);

        // Check cart was cleared
        $this->assertEmpty(session('cart', []));

        // Check email was sent
        Mail::assertSent(OrderConfirmation::class, function ($mail) use ($order) {
            return $mail->order->id === $order->id;
        });
    }

    public function test_paypal_payment_requires_authentication(): void
    {
        $response = $this->post(route('checkout.paypal'), [
            'terms_accepted' => 1,
        ]);
        
        $response->assertRedirect(route('login'));
    }

    public function test_paypal_payment_validation(): void
    {
        $response = $this->actingAs($this->user)->post(route('checkout.paypal'), []);
        
        $response->assertSessionHasErrors(['terms_accepted']);
    }

    public function test_checkout_success_requires_authentication(): void
    {
        $order = Order::factory()->create();
        
        $response = $this->get(route('checkout.success', $order));
        
        $response->assertRedirect(route('login'));
    }

    public function test_checkout_success_prevents_access_to_other_users_orders(): void
    {
        $otherUser = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $otherUser->id]);
        
        $response = $this->actingAs($this->user)->get(route('checkout.success', $order));
        
        $response->assertStatus(403);
    }

    public function test_checkout_success_displays_order_details(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'ebook_id' => $this->ebook->id,
            'price' => 29.99,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->get(route('checkout.success', $order));
        
        $response->assertStatus(200);
        $response->assertViewIs('checkout.success');
        $response->assertSee($order->order_number);
        $response->assertSee('$29.99');
        $response->assertSee($this->ebook->title);
    }

    private function mockStripeCharge()
    {
        // Mock the Stripe Charge::create method to return a successful charge
        $this->mock(\Stripe\Charge::class, function ($mock) {
            $mock->shouldReceive('create')
                ->andReturn((object)[
                    'id' => 'ch_test_charge',
                    'amount' => 2999,
                    'currency' => 'usd',
                    'status' => 'succeeded'
                ]);
        });
    }
}
