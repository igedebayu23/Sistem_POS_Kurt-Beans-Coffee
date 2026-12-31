<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\StockIn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SprintTwoOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_set_minimum_stock_and_see_low_stock_alert(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $ingredient = Ingredient::create([
            'name' => 'Biji Kopi',
            'unit' => 'gram',
            'current_stock' => 100,
            'min_stock' => 20,
        ]);

        $this->actingAs($owner)
            ->put(route('ingredients.update', $ingredient), [
                'name' => $ingredient->name,
                'unit' => $ingredient->unit,
                'current_stock' => 20,
                'min_stock' => 20,
            ])
            ->assertRedirect(route('ingredients.index'));

        $this->assertSame('20.00', $ingredient->refresh()->min_stock);
        Ingredient::create([
            'name' => 'Sirup',
            'unit' => 'ml',
            'current_stock' => 0,
            'min_stock' => 0,
        ]);

        $this->actingAs($owner)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Peringatan stok bahan baku')
            ->assertSee('Biji Kopi: 20 gram (Menipis)')
            ->assertSee('Sirup: 0 ml (Habis)');
        $this->actingAs($owner)->get(route('ingredients.index'))
            ->assertOk()
            ->assertSee('Menipis')
            ->assertSee('Habis');
    }

    public function test_stock_adjustment_reduces_stock_and_rejects_excess_quantity(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $ingredient = Ingredient::create([
            'name' => 'Susu',
            'unit' => 'ml',
            'current_stock' => 50,
            'min_stock' => 10,
        ]);

        $this->actingAs($owner)
            ->post(route('stock-adjustments.store'), [
                'ingredient_id' => $ingredient->id,
                'type' => 'waste',
                'quantity' => 12.5,
                'adjusted_at' => today()->toDateString(),
                'notes' => 'Tumpah',
            ])
            ->assertRedirect(route('stock-adjustments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stock_adjustments', [
            'ingredient_id' => $ingredient->id,
            'type' => 'waste',
            'quantity' => 12.5,
            'notes' => 'Tumpah',
        ]);
        $this->assertEquals(37.5, (float) $ingredient->refresh()->current_stock);

        $this->actingAs($owner)
            ->post(route('stock-adjustments.store'), [
                'ingredient_id' => $ingredient->id,
                'type' => 'sales_use',
                'quantity' => 2,
                'adjusted_at' => today()->toDateString(),
                'notes' => 'Pemakaian untuk pesanan',
            ])
            ->assertRedirect(route('stock-adjustments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stock_adjustments', [
            'ingredient_id' => $ingredient->id,
            'type' => 'sales_use',
            'quantity' => 2,
            'notes' => 'Pemakaian untuk pesanan',
        ]);
        $this->assertEquals(35.5, (float) $ingredient->refresh()->current_stock);

        $this->actingAs($owner)
            ->post(route('stock-adjustments.store'), [
                'ingredient_id' => $ingredient->id,
                'type' => 'internal_use',
                'quantity' => 40,
                'adjusted_at' => today()->toDateString(),
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(2, StockAdjustment::count());
        $this->assertEquals(35.5, (float) $ingredient->refresh()->current_stock);

        $this->actingAs($owner)->get(route('stock-adjustments.index'))
            ->assertOk()
            ->assertSee('Terbuang dan rusak')
            ->assertSee('Dipakai untuk penjualan')
            ->assertSee('Dipakai untuk internal')
            ->assertDontSee('Opname');
    }

    public function test_dashboard_calculates_today_sales_items_and_purchases_only(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $category = Category::create(['name' => 'Kopi', 'slug' => 'kopi']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Latte',
            'price' => 25000,
            'is_available' => true,
        ]);
        $cashOrder = $this->makeOrder($owner, 'INV-TODAY-CASH', 'cash', 50000);
        $qrisOrder = $this->makeOrder($owner, 'INV-TODAY-QRIS', 'qris', 30000);
        $oldOrder = $this->makeOrder($owner, 'INV-YESTERDAY', 'cash', 90000);
        $oldOrder->forceFill(['created_at' => now()->subDay()])->save();

        OrderItem::create(['order_id' => $cashOrder->id, 'product_id' => $product->id, 'quantity' => 2, 'unit_price' => 25000, 'subtotal' => 50000]);
        OrderItem::create(['order_id' => $qrisOrder->id, 'product_id' => $product->id, 'quantity' => 3, 'unit_price' => 10000, 'subtotal' => 30000]);
        OrderItem::create(['order_id' => $oldOrder->id, 'product_id' => $product->id, 'quantity' => 9, 'unit_price' => 10000, 'subtotal' => 90000]);
        $ingredient = Ingredient::create(['name' => 'Kopi', 'unit' => 'gram', 'current_stock' => 100, 'min_stock' => 0]);
        StockIn::create(['ingredient_id' => $ingredient->id, 'quantity' => 10, 'purchase_cost' => 12000, 'purchase_date' => today()]);
        StockIn::create(['ingredient_id' => $ingredient->id, 'quantity' => 10, 'purchase_cost' => 6000, 'purchase_date' => today()->subDay()]);

        $this->actingAs($owner)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('todayRevenue', 80000.0)
            ->assertViewHas('cashRevenue', 50000.0)
            ->assertViewHas('qrisRevenue', 30000.0)
            ->assertViewHas('transactionCount', 2)
            ->assertViewHas('itemsSold', 5)
            ->assertViewHas('stockPurchaseTotal', 12000.0)
            ->assertViewHas('netCashflow', 68000.0);
    }

    public function test_order_history_filters_by_date_and_invoice_has_printable_details(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $category = Category::create(['name' => 'Tea', 'slug' => 'tea']);
        $product = Product::create(['category_id' => $category->id, 'name' => 'Matcha', 'price' => 20000, 'is_available' => true]);
        $todayOrder = $this->makeOrder($owner, 'INV-TODAY', 'qris', 20000);
        $yesterdayOrder = $this->makeOrder($owner, 'INV-YESTERDAY', 'cash', 25000);
        $yesterdayOrder->forceFill(['created_at' => now()->subDay()])->save();
        OrderItem::create(['order_id' => $todayOrder->id, 'product_id' => $product->id, 'quantity' => 1, 'unit_price' => 20000, 'subtotal' => 20000]);

        $this->actingAs($owner)->get(route('orders.index'))
            ->assertOk()
            ->assertViewHas('selectedDate', today()->toDateString())
            ->assertSee('INV-TODAY')
            ->assertDontSee('INV-YESTERDAY');

        $this->actingAs($owner)->get(route('orders.show', $todayOrder))
            ->assertOk()
            ->assertSee('Matcha')
            ->assertSee('Cetak Ulang Struk')
            ->assertSee('window.print()');
    }

    private function makeOrder(User $owner, string $invoiceNumber, string $paymentMethod, float $totalAmount): Order
    {
        return Order::create([
            'user_id' => $owner->id,
            'invoice_number' => $invoiceNumber,
            'total_amount' => $totalAmount,
            'payment_method' => $paymentMethod,
            'cash_received' => $totalAmount,
            'change_amount' => 0,
        ]);
    }
}
