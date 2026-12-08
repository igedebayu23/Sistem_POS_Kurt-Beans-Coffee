<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_cash_checkout_rejects_insufficient_cash_received(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $category = Category::create(['name' => 'Espresso Based', 'slug' => 'espresso-based']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Cappuccino',
            'price' => 28000,
            'is_available' => true,
        ]);

        $this->actingAs($owner)
            ->postJson(route('pos.orders.store'), [
                'customer_name' => 'Budi',
                'payment_method' => 'cash',
                'cash_received' => 20000,
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'notes' => 'less sugar',
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('cash_received');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_cash_checkout_saves_order_with_unique_invoice_and_change_amount(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $category = Category::create(['name' => 'Espresso Based', 'slug' => 'espresso-based']);
        $latte = Product::create([
            'category_id' => $category->id,
            'name' => 'Cafe Latte',
            'price' => 25000,
            'is_available' => true,
        ]);
        $croissant = Product::create([
            'category_id' => $category->id,
            'name' => 'Butter Croissant',
            'price' => 22000,
            'is_available' => true,
        ]);

        $today = now()->format('Ymd');

        $response1 = $this->actingAs($owner)
            ->postJson(route('pos.orders.store'), [
                'customer_name' => 'Adit',
                'payment_method' => 'cash',
                'cash_received' => 100000,
                'items' => [
                    [
                        'product_id' => $latte->id,
                        'quantity' => 2,
                        'notes' => 'less ice, extra shot',
                    ],
                    [
                        'product_id' => $croissant->id,
                        'quantity' => 1,
                        'notes' => '',
                    ],
                ],
            ]);

        $response1->assertCreated()
            ->assertJsonPath('order.invoice_number', "INV-{$today}-0001")
            ->assertJsonPath('order.total_amount', 72000)
            ->assertJsonPath('order.cash_received', 100000)
            ->assertJsonPath('order.change_amount', 28000);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $latte->id,
            'quantity' => 2,
            'unit_price' => 25000,
            'subtotal' => 50000,
            'notes' => 'less ice, extra shot',
        ]);

        // Second order on same day gets sequential unique invoice number
        $response2 = $this->actingAs($owner)
            ->postJson(route('pos.orders.store'), [
                'customer_name' => 'Bayu',
                'payment_method' => 'qris',
                'items' => [
                    [
                        'product_id' => $latte->id,
                        'quantity' => 1,
                    ],
                ],
            ]);

        $response2->assertCreated()
            ->assertJsonPath('order.invoice_number', "INV-{$today}-0002")
            ->assertJsonPath('order.payment_method', 'qris')
            ->assertJsonPath('order.total_amount', 25000)
            ->assertJsonPath('order.cash_received', 25000)
            ->assertJsonPath('order.change_amount', 0);

        $this->assertSame(2, Order::count());

        // Product that already has order_items cannot be deleted (onDelete restrict protection)
        $this->actingAs($owner)
            ->delete(route('products.destroy', $latte))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('products', ['id' => $latte->id]);
    }

    public function test_checkout_rejects_unavailable_product(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $category = Category::create(['name' => 'Non-Coffee', 'slug' => 'non-coffee']);
        $soldOut = Product::create([
            'category_id' => $category->id,
            'name' => 'Red Velvet',
            'price' => 26000,
            'is_available' => false,
        ]);

        $this->actingAs($owner)
            ->postJson(route('pos.orders.store'), [
                'payment_method' => 'qris',
                'items' => [
                    [
                        'product_id' => $soldOut->id,
                        'quantity' => 1,
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('items.0.product_id');

        $this->assertDatabaseCount('orders', 0);
    }
}
