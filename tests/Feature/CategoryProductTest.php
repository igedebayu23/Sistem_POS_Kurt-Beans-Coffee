<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_manage_categories_and_cannot_delete_category_with_products(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->post(route('categories.store'), ['name' => 'Espresso Based'])
            ->assertRedirect(route('categories.index'));

        $category = Category::where('slug', 'espresso-based')->firstOrFail();

        $this->actingAs($owner)
            ->put(route('categories.update', $category), ['name' => 'Signature Espresso'])
            ->assertRedirect(route('categories.index'));

        $category->refresh();
        $this->assertSame('Signature Espresso', $category->name);
        $this->assertSame('signature-espresso', $category->slug);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Americano',
            'price' => 22000,
            'is_available' => true,
        ]);

        // Must prevent deleting category that still has products
        $this->actingAs($owner)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Deleting empty category succeeds
        $emptyCategory = Category::create(['name' => 'Snack', 'slug' => 'snack']);
        $this->actingAs($owner)
            ->delete(route('categories.destroy', $emptyCategory))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $emptyCategory->id]);
    }

    public function test_owner_can_create_product_with_image_and_quick_toggle_availability(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);
        $category = Category::create(['name' => 'Non-Coffee', 'slug' => 'non-coffee']);

        $image = UploadedFile::fake()->create('matcha.jpg', 500, 'image/jpeg');

        $this->actingAs($owner)
            ->post(route('products.store'), [
                'category_id' => $category->id,
                'name' => 'Matcha Latte',
                'price' => 28000,
                'image' => $image,
                'is_available' => '1',
            ])
            ->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Matcha Latte')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
        $this->assertTrue($product->is_available);

        // Quick toggle to unavailable (Habis)
        $this->actingAs($owner)
            ->patchJson(route('products.toggle-availability', $product))
            ->assertOk()
            ->assertJson([
                'id' => $product->id,
                'is_available' => false,
                'status_label' => 'Habis',
            ]);

        $this->assertFalse($product->refresh()->is_available);

        // Product marked Habis must not appear on POS page
        $this->actingAs($owner)
            ->get(route('pos.index'))
            ->assertOk()
            ->assertDontSee('Matcha Latte');
    }

    public function test_product_image_rejects_oversized_or_invalid_file(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);
        $category = Category::create(['name' => 'Manual Brew', 'slug' => 'manual-brew']);

        $oversized = UploadedFile::fake()->create('big.jpg', 3000, 'image/jpeg');

        $this->actingAs($owner)
            ->post(route('products.store'), [
                'category_id' => $category->id,
                'name' => 'V60 Arabika',
                'price' => 30000,
                'image' => $oversized,
            ])
            ->assertSessionHasErrors('image');
    }
}
