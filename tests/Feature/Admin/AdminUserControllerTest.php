<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class AdminUserControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Create regular user
        $this->regularUser = User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);
    }

    /** @test */
    public function admin_can_view_users_index()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index'));

        $response->assertStatus(200)
            ->assertViewIs('admin.users.index')
            ->assertViewHas(['users', 'totalUsers', 'adminUsers', 'verifiedUsers', 'recentUsers']);
    }

    /** @test */
    public function regular_user_cannot_access_admin_users()
    {
        $response = $this->actingAs($this->regularUser)
            ->get(route('admin.users.index'));

        $response->assertStatus(403);
    }

    /** @test */
    public function guest_cannot_access_admin_users()
    {
        $response = $this->get(route('admin.users.index'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function admin_can_search_users()
    {
        User::factory()->create(['name' => 'John Doe', 'is_admin' => false]);
        User::factory()->create(['name' => 'Jane Smith', 'is_admin' => false]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index', ['search' => 'John']));

        $response->assertStatus(200);
        $this->assertStringContainsString('John Doe', $response->getContent());
        $this->assertStringNotContainsString('Jane Smith', $response->getContent());
    }

    /** @test */
    public function admin_can_filter_users_by_role()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index', ['role' => 'admin']));

        $response->assertStatus(200);
        $this->assertStringContainsString($this->admin->name, $response->getContent());
    }

    /** @test */
    public function admin_can_filter_users_by_verification_status()
    {
        User::factory()->create(['email_verified_at' => null, 'is_admin' => false]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index', ['status' => 'unverified']));

        $response->assertStatus(200);
    }

    /** @test */
    public function admin_can_view_create_user_form()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.create'));

        $response->assertStatus(200)
            ->assertViewIs('admin.users.create');
    }

    /** @test */
    public function admin_can_create_new_user()
    {
        $userData = [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_admin' => '1',
            'email_verified' => '1',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.store'), $userData);

        $response->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'is_admin' => true,
        ]);

        $user = User::where('email', 'newuser@example.com')->first();
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertNotNull($user->email_verified_at);
    }

    /** @test */
    public function admin_can_create_user_without_admin_privileges()
    {
        $userData = [
            'name' => 'Regular New User',
            'email' => 'regular@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            // Not setting is_admin and email_verified
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.store'), $userData);

        $response->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Regular New User',
            'email' => 'regular@example.com',
            'is_admin' => false,
        ]);

        $user = User::where('email', 'regular@example.com')->first();
        $this->assertNull($user->email_verified_at);
    }

    /** @test */
    public function user_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'invalid-email',
                'password' => '123', // Too short
            ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    /** @test */
    public function user_creation_requires_unique_email()
    {
        $userData = [
            'name' => 'Duplicate User',
            'email' => $this->regularUser->email, // Existing email
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.store'), $userData);

        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function admin_can_view_user_details()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.show', $this->regularUser));

        $response->assertStatus(200)
            ->assertViewIs('admin.users.show')
            ->assertViewHas(['user', 'orderCount', 'downloadCount', 'totalSpent', 'recentOrders']);
    }

    /** @test */
    public function admin_can_view_edit_user_form()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.edit', $this->regularUser));

        $response->assertStatus(200)
            ->assertViewIs('admin.users.edit')
            ->assertViewHas('user');
    }

    /** @test */
    public function admin_can_update_user()
    {
        $updateData = [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'is_admin' => '1',
            'email_verified' => '1',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.users.update', $this->regularUser), $updateData);

        $response->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $this->regularUser->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'is_admin' => true,
        ]);

        $this->regularUser->refresh();
        $this->assertNotNull($this->regularUser->email_verified_at);
    }

    /** @test */
    public function admin_can_update_user_password()
    {
        $updateData = [
            'name' => $this->regularUser->name,
            'email' => $this->regularUser->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.users.update', $this->regularUser), $updateData);

        $response->assertRedirect()
            ->assertSessionHas('success');

        $this->regularUser->refresh();
        $this->assertTrue(Hash::check('newpassword123', $this->regularUser->password));
    }

    /** @test */
    public function admin_can_update_user_without_password()
    {
        $originalPassword = $this->regularUser->password;
        
        $updateData = [
            'name' => 'Updated Name Only',
            'email' => $this->regularUser->email,
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.users.update', $this->regularUser), $updateData);

        $response->assertRedirect()
            ->assertSessionHas('success');

        $this->regularUser->refresh();
        $this->assertEquals('Updated Name Only', $this->regularUser->name);
        $this->assertEquals($originalPassword, $this->regularUser->password);
    }

    /** @test */
    public function user_update_requires_valid_data()
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.users.update', $this->regularUser), [
                'name' => '',
                'email' => 'invalid-email',
                'password' => '123', // Too short
            ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    /** @test */
    public function admin_can_toggle_user_admin_status()
    {
        $this->assertFalse($this->regularUser->is_admin);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.toggle-admin', $this->regularUser));

        $response->assertRedirect()
            ->assertSessionHas('success');

        $this->regularUser->refresh();
        $this->assertTrue($this->regularUser->is_admin);

        // Toggle back
        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.toggle-admin', $this->regularUser));

        $this->regularUser->refresh();
        $this->assertFalse($this->regularUser->is_admin);
    }

    /** @test */
    public function admin_can_verify_user_email()
    {
        $unverifiedUser = User::factory()->create([
            'email_verified_at' => null,
            'is_admin' => false,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.verify-email', $unverifiedUser));

        $response->assertRedirect()
            ->assertSessionHas('success');

        $unverifiedUser->refresh();
        $this->assertNotNull($unverifiedUser->email_verified_at);
    }

    /** @test */
    public function admin_can_delete_user()
    {
        $userToDelete = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $userToDelete));

        $response->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', [
            'id' => $userToDelete->id,
        ]);
    }

    /** @test */
    public function admin_cannot_delete_themselves()
    {
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $this->admin));

        $response->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
        ]);
    }

    /** @test */
    public function admin_cannot_remove_own_admin_privileges()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.toggle-admin', $this->admin));

        $response->assertRedirect()
            ->assertSessionHas('error');

        $this->admin->refresh();
        $this->assertTrue($this->admin->is_admin);
    }

    /** @test */
    public function users_are_paginated()
    {
        // Create 25 users to test pagination
        User::factory(25)->create(['is_admin' => false]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index'));

        $response->assertStatus(200);
        $this->assertStringContainsString('Pagination', $response->getContent());
    }

    /** @test */
    public function admin_can_filter_by_date_range()
    {
        $oldUser = User::factory()->create([
            'created_at' => now()->subDays(30),
            'is_admin' => false,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index', [
                'date_from' => now()->subDays(7)->format('Y-m-d'),
                'date_to' => now()->format('Y-m-d'),
            ]));

        $response->assertStatus(200);
        $this->assertStringNotContainsString($oldUser->name, $response->getContent());
    }

    /** @test */
    public function statistics_are_calculated_correctly()
    {
        // Create additional users for statistics
        User::factory(3)->create(['is_admin' => false, 'email_verified_at' => now()]);
        User::factory(2)->create(['is_admin' => true, 'email_verified_at' => now()]);
        User::factory(1)->create(['is_admin' => false, 'email_verified_at' => null]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index'));

        $response->assertStatus(200);
        
        // Total users should be: 2 (setUp) + 3 + 2 + 1 = 8
        $this->assertStringContainsString('8', $response->getContent());
    }
}