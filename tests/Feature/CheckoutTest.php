<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_checkout_creates_an_order_and_decrements_stock(): void
    {
        $category = Category::create(['name' => 'Accessoires', 'slug' => 'accessoires']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Sac de voyage',
            'slug' => 'sac-de-voyage',
            'price' => 12000,
            'image_url' => 'https://example.com/sac.jpg',
            'stock' => 5,
        ]);

        $this->post(route('cart.store', $product), ['quantity' => 2])
            ->assertRedirect();

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Amina Diallo',
            'customer_email' => 'amina@example.com',
            'customer_phone' => '+221700000000',
            'shipping_address' => 'Dakar',
        ]);

        $response->assertRedirect(route('checkout.create'))
            ->assertSessionHas('order_number');
        $this->assertDatabaseHas('orders', [
            'customer_email' => 'amina@example.com',
            'total_amount' => 24000,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 12000,
        ]);
        $this->assertSame(3, $product->fresh()->stock);
    }
}
