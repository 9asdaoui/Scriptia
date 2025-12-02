<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Ebook;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        // Create admin user
        $this->admin = User::factory()->create([
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Create customer user
        $this->customer = User::factory()->create([
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        // Create test data
        $category = Category::factory()->create();
        $ebook = Ebook::factory()->create(['category_id' => $category->id]);

        // Create test order
        $this->order = Order::factory()->create([
            'user_id' => $this->customer->id,
            'payment_status' => 'pending',
            'total_amount' => 29.99,
        ]);

        OrderItem::factory()->create([
            'order_id' => $this->order->id,
            'ebook_id' => $ebook->id,
            'price' => 29.99,
            'quantity' => 1,
        ]);
    }

    public function test_admin_can_access_orders_index()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index'));

        $response->assertSuccessful();
        $response->assertViewIs('admin.orders.index');
        $response->assertViewHas('orders');
        $response->assertSee($this->order->order_number);
    }

    public function test_admin_can_view_order_details()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.show', $this->order));

        $response->assertSuccessful();
        $response->assertViewIs('admin.orders.show');
        $response->assertViewHas('order');
        $response->assertSee($this->order->order_number);
        $response->assertSee($this->customer->name);
    }

    public function test_admin_can_access_order_edit_page()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.edit', $this->order));

        $response->assertSuccessful();
        $response->assertViewIs('admin.orders.edit');
        $response->assertViewHas('order');
        $response->assertSee('Edit Order');
    }

    public function test_admin_can_update_order_status()
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.orders.update', $this->order), [
                'payment_status' => 'completed',
                'payment_method' => 'stripe',
                'total_amount' => $this->order->total_amount,
                'order_number' => $this->order->order_number,
                'billing_name' => $this->order->billing_name,
                'billing_email' => $this->order->billing_email,
            ]);

        $response->assertRedirect(route('admin.orders.show', $this->order));
        $response->assertSessionHas('success');

        $this->order->refresh();
        $this->assertEquals('completed', $this->order->payment_status);
        $this->assertEquals('stripe', $this->order->payment_method);
    }

    public function test_admin_can_update_payment_status_via_quick_action()
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.orders.update-status', $this->order), [
                'status' => 'completed',
            ]);

        $response->assertSuccessful();
        $response->assertJson([
            'success' => true,
            'message' => 'Order status updated successfully.',
            'new_status' => 'completed'
        ]);

        $this->order->refresh();
        $this->assertEquals('completed', $this->order->payment_status);
    }

    public function test_admin_can_filter_orders_by_status()
    {
        // Create another order with different status
        $completedOrder = Order::factory()->create([
            'user_id' => $this->customer->id,
            'payment_status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index', ['status' => 'completed']));

        $response->assertSuccessful();
        $response->assertSee($completedOrder->order_number);
        $response->assertDontSee($this->order->order_number);
    }

    public function test_admin_can_search_orders()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index', ['search' => $this->order->order_number]));

        $response->assertSuccessful();
        $response->assertSee($this->order->order_number);
    }

    public function test_admin_can_generate_downloads_for_completed_order()
    {
        $this->order->update(['payment_status' => 'completed']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.orders.generate-downloads', $this->order));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check that downloads were created
        $this->assertDatabaseHas('downloads', [
            'order_id' => $this->order->id,
        ]);
    }

    public function test_non_admin_cannot_access_order_management()
    {
        $response = $this->actingAs($this->customer)
            ->get(route('admin.orders.index'));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_order_management()
    {
        $response = $this->get(route('admin.orders.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_order_validation_rules()
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.orders.update', $this->order), [
                'payment_status' => 'invalid_status',
                'total_amount' => -10,
                'order_number' => '', // empty order number
                // Missing required billing fields
            ]);

        $response->assertSessionHasErrors(['payment_status', 'total_amount', 'order_number', 'billing_name', 'billing_email']);
    }

    public function test_admin_can_export_orders_csv()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.export.csv'));

        $response->assertSuccessful();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertHeader('content-disposition');
    }
}