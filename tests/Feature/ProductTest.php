<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_product_without_selecting_category(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/products', [
                'name' => 'Kopi Hitam',
                'price' => 15000,
                'stock' => 25,
            ]);

        $response->assertRedirect('/products');
        $this->assertCount(1, Product::all());
        $this->assertDatabaseHas('products', ['name' => 'Kopi Hitam']);
        $this->assertTrue(Category::where('name', 'Umum')->exists());
    }
}
