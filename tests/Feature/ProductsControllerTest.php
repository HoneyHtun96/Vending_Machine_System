<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductsControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */

     public function test_admin_can_create_a_product(): void
    {
        // Arrange: Create an admin user
        $admin = User::factory()->create(['role' => 'Admin']);

        // Act: Authenticate as the admin and send a POST request
        $response = $this->actingAs($admin)->post('/products', [
            'name' => 'Test Soda',
            'price' => 1.50,
            'quantity_available' => 100
        ]);

        // Assert: Check for a successful redirect and that the product exists
        $response->assertStatus(302); // Asserts a redirect
        $this->assertDatabaseHas('products', [
            'name' => 'Test Soda',
            'price' => 1.50,
            'quantity_available' => 100
        ]);
    }

    public function test_non_admin_cannot_create_a_product(): void
    {
        // Arrange: Create a regular user
        $user = User::factory()->create(['role' => 'User']);

        // Act: Authenticate as the user and send a POST request
        $response = $this->actingAs($user)->post('/products', [
            'name' => 'Unauthorized Soda',
            'price' => 1.50,
            'quantity_available' => 100
        ]);

        // Assert: Check for a 403 Forbidden status
        $response->assertStatus(403);
    }
}
