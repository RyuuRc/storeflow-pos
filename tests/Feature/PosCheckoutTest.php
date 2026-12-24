<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_cash_checkout_applies_discount_saves_snapshot_and_decrements_stock(): void
    {
        $user = User::factory()->create(['store_name' => 'Corner Cafe']);
        $category = Category::query()->create(['user_id' => $user->id, 'name' => 'Drinks']);
        $product = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Matcha Latte',
            'price' => 10.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('pos.checkout'), [
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'discount_percent' => 10,
            'payment_method' => 'cash',
            'amount_paid' => 20.00,
            'notes' => 'Less ice',
        ]);

        $sale = Sale::query()->ownedBy($user)->firstOrFail();

        $response->assertRedirect(route('sales.show', $sale));
        $this->assertSame('INV-00001', $sale->invoice_number);
        $this->assertSame('20.00', $sale->subtotal);
        $this->assertSame('2.00', $sale->discount);
        $this->assertSame('18.00', $sale->total);
        $this->assertSame('20.00', $sale->amount_paid);
        $this->assertSame('2.00', $sale->change_amount);

        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'product_name' => 'Matcha Latte',
            'quantity' => 2,
            'subtotal' => 20.00,
        ]);

        $this->assertSame(8, $product->fresh()->stock);

        $this->actingAs($user)
            ->get(route('sales.receipt', $sale))
            ->assertOk()
            ->assertSee('Corner Cafe')
            ->assertSee('INV-00001');
    }

    public function test_digital_payment_requires_confirmation_and_succeeds_when_confirmed(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create(['user_id' => $user->id, 'name' => 'Bakery']);
        $product = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Muffin',
            'price' => 4.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('pos.checkout'), [
                'items' => [['product_id' => $product->id, 'quantity' => 2]],
                'payment_method' => 'digital',
            ])
            ->assertSessionHasErrors('digital_confirmed');

        $this->assertSame(0, Sale::query()->count());
        $this->assertSame(10, $product->fresh()->stock);

        $this->actingAs($user)
            ->post(route('pos.checkout'), [
                'items' => [['product_id' => $product->id, 'quantity' => 2]],
                'payment_method' => 'digital',
                'digital_confirmed' => '1',
            ])
            ->assertRedirect();

        $sale = Sale::query()->ownedBy($user)->firstOrFail();
        $this->assertSame('8.00', $sale->amount_paid);
        $this->assertSame('0.00', $sale->change_amount);
        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_checkout_rolls_back_on_insufficient_stock_inactive_product_or_underpayment(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create(['user_id' => $user->id, 'name' => 'Goods']);

        $active = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Mug',
            'price' => 15.00,
            'stock' => 2,
            'is_active' => true,
        ]);

        $inactive = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Discontinued Mug',
            'price' => 15.00,
            'stock' => 10,
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->post(route('pos.checkout'), [
                'items' => [['product_id' => $active->id, 'quantity' => 5]],
                'payment_method' => 'cash',
                'amount_paid' => 100,
            ])
            ->assertSessionHasErrors('items');

        $this->actingAs($user)
            ->post(route('pos.checkout'), [
                'items' => [
                    ['product_id' => $active->id, 'quantity' => 1],
                    ['product_id' => $inactive->id, 'quantity' => 1],
                ],
                'payment_method' => 'cash',
                'amount_paid' => 100,
            ])
            ->assertSessionHasErrors('items');

        $this->actingAs($user)
            ->post(route('pos.checkout'), [
                'items' => [['product_id' => $active->id, 'quantity' => 2]],
                'payment_method' => 'cash',
                'amount_paid' => 20,
            ])
            ->assertSessionHasErrors('amount_paid');

        $this->assertSame(0, Sale::query()->count());
        $this->assertSame(2, $active->fresh()->stock);
        $this->assertSame(10, $inactive->fresh()->stock);
    }
}
