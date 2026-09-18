<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ShoppingCart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAddTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_a_product_to_cart(): void
    {
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'description' => 'A test product.',
            'sku' => 'SKU-001',
            'price' => 220.07,
            'stock_quantity' => 10,
            'track_stock' => true,
            'is_active' => true,
        ]);

        $response = $this->post(route('cart.add', ['product' => $product->id]));

        $response->assertRedirect();

        $cartItem = ShoppingCart::first();

        $this->assertNotNull($cartItem);
        $this->assertSame($product->id, $cartItem->product_id);
        $this->assertSame(1, $cartItem->quantity);
        $this->assertSame(220.07, (float) $cartItem->price);
    }
}
