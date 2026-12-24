<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_manage_categories_products_and_store_settings(): void
    {
        $user = User::factory()->create([
            'store_name' => 'Starter Shop',
            'currency_symbol' => '$',
        ]);

        // Create category
        $this->actingAs($user)
            ->post(route('categories.store'), [
                'name' => 'Accessories',
                'description' => 'Everyday essentials',
            ])
            ->assertRedirect(route('categories.index'));

        $category = Category::query()->ownedBy($user)->firstOrFail();

        // Create product
        $this->actingAs($user)
            ->post(route('products.store'), [
                'category_id' => $category->id,
                'name' => 'Canvas Tote',
                'sku' => 'TOT-01',
                'price' => 18.50,
                'stock' => 12,
                'low_stock_threshold' => 4,
                'is_active' => '1',
            ])
            ->assertRedirect(route('products.index'));

        $product = Product::query()->ownedBy($user)->firstOrFail();

        // Category with products cannot be deleted
        $this->actingAs($user)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Quick stock update
        $this->actingAs($user)
            ->patch(route('products.stock.update', $product), ['stock' => 25])
            ->assertSessionHas('success');

        $this->assertSame(25, $product->fresh()->stock);

        // Update store settings
        $this->actingAs($user)
            ->put(route('settings.store.update'), [
                'store_name' => 'Urban Tote Co.',
                'currency_symbol' => '£',
                'locale' => 'en',
            ])
            ->assertRedirect(route('settings.edit'));

        $this->assertSame('Urban Tote Co.', $user->fresh()->store_name);
        $this->assertSame('£', $user->fresh()->currency_symbol);

        // Views render cleanly
        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee('Urban Tote Co.');
        $this->actingAs($user)->get(route('categories.create'))->assertOk();
        $this->actingAs($user)->get(route('categories.edit', $category))->assertOk();
        $this->actingAs($user)->get(route('products.create'))->assertOk();
        $this->actingAs($user)->get(route('products.edit', $product))->assertOk();
        $this->actingAs($user)->get(route('reports.index'))->assertOk()->assertSee('Sales Reports');
        $this->actingAs($user)->get(route('reports.print'))->assertOk()->assertSee('Urban Tote Co.');
    }

    public function test_product_referenced_by_sale_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create(['user_id' => $user->id, 'name' => 'Tech']);
        $product = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'USB-C Cable',
            'price' => 12.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('pos.checkout'), [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'payment_method' => 'cash',
            'amount_paid' => 20,
        ])->assertRedirect();

        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertSame(1, Sale::query()->ownedBy($user)->count());
    }
}
