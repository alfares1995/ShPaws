<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_address_can_be_created_with_shipping_type(): void
    {
        $order = Order::create([
            'order_number' => 'ORD-TEST-123',
            'user_id' => null,
            'guest_email' => 'guest@example.com',
            'status' => 'pending',
            'subtotal' => 10.00,
            'tax_amount' => 2.00,
            'shipping_amount' => 5.00,
            'discount_amount' => 0.00,
            'total_amount' => 17.00,
            'currency' => 'GBP',
        ]);

        OrderAddress::create([
            'order_id' => $order->id,
            'type' => 'shipping',
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'address_line_1' => '123 Main St',
            'city' => 'Leeds',
            'state' => 'West Yorkshire',
            'postal_code' => 'LS1 1AA',
            'country' => 'GB',
            'phone' => '07777777777',
        ]);

        $this->assertDatabaseHas('order_addresses', [
            'order_id' => $order->id,
            'type' => 'shipping',
            'first_name' => 'Jane',
            'phone' => '07777777777',
        ]);
    }
}
