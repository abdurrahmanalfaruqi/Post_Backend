<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_sale()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $product = Product::create([
            'name' => 'Test Product',
            'price' => 1000,
            'stock' => 50,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/sales', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'qty' => 2
                    ]
                ]
            ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['message']);
    }
}
