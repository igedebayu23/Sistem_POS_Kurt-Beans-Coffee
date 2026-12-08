<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryStockInTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_crud_ingredients(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->post(route('ingredients.store'), [
                'name' => 'Biji Kopi Arabika',
                'unit' => 'gram',
                'current_stock' => 250,
            ])
            ->assertRedirect(route('ingredients.index'));

        $ingredient = Ingredient::where('name', 'Biji Kopi Arabika')->firstOrFail();
        $this->assertEquals(250.0, (float) $ingredient->current_stock);

        $this->actingAs($owner)
            ->put(route('ingredients.update', $ingredient), [
                'name' => 'Biji Kopi Arabika Gayo',
                'unit' => 'gram',
                'current_stock' => 300,
            ])
            ->assertRedirect(route('ingredients.index'));

        $this->assertSame('Biji Kopi Arabika Gayo', $ingredient->refresh()->name);
        $this->assertEquals(300.0, (float) $ingredient->current_stock);
    }

    public function test_recording_stock_in_atomically_increments_ingredient_current_stock(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $ingredient = Ingredient::create([
            'name' => 'Susu UHT Full Cream',
            'unit' => 'ml',
            'current_stock' => 1000,
        ]);

        $this->actingAs($owner)
            ->post(route('stock-ins.store'), [
                'ingredient_id' => $ingredient->id,
                'quantity' => 2500.50,
                'purchase_cost' => 45000,
                'purchase_date' => '2026-12-08',
                'notes' => 'Supplier Susu Segar',
            ])
            ->assertRedirect(route('stock-ins.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stock_ins', [
            'ingredient_id' => $ingredient->id,
            'quantity' => 2500.50,
            'purchase_cost' => 45000,
            'notes' => 'Supplier Susu Segar',
        ]);

        $this->assertEquals(3500.50, (float) $ingredient->refresh()->current_stock);
    }
}
