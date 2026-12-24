<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_landing_page_and_can_register_isolated_account(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('StoreFlow POS');

        $this->get('/dashboard')->assertRedirect(route('login'));

        $this->post('/register', [
            'name' => 'Jane Doe',
            'store_name' => 'Jane Goods',
            'currency_symbol' => '€',
            'email' => 'jane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'store_name' => 'Jane Goods',
            'currency_symbol' => '€',
        ]);
    }

    public function test_users_cannot_access_or_modify_each_others_store_data(): void
    {
        $alice = User::factory()->create(['store_name' => 'Alice Shop']);
        $bob = User::factory()->create(['store_name' => 'Bob Shop']);

        $aliceCategory = Category::query()->create([
            'user_id' => $alice->id,
            'name' => 'Coffee',
        ]);

        $bobCategory = Category::query()->create([
            'user_id' => $bob->id,
            'name' => 'Books',
        ]);

        $aliceProduct = Product::query()->create([
            'user_id' => $alice->id,
            'category_id' => $aliceCategory->id,
            'name' => 'Espresso',
            'price' => 4.50,
            'stock' => 20,
            'is_active' => true,
        ]);

        $bobProduct = Product::query()->create([
            'user_id' => $bob->id,
            'category_id' => $bobCategory->id,
            'name' => 'Mystery Novel',
            'price' => 19.99,
            'stock' => 10,
            'is_active' => true,
        ]);

        $bobSale = Sale::query()->create([
            'user_id' => $bob->id,
            'invoice_number' => 'INV-00001',
            'sold_at' => now(),
            'subtotal' => 19.99,
            'discount' => 0,
            'total' => 19.99,
            'payment_method' => 'card',
            'amount_paid' => 19.99,
            'change_amount' => 0,
        ]);

        // Alice only sees her own catalog & sales
        $this->actingAs($alice)
            ->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Coffee')
            ->assertDontSee('Books');

        $this->actingAs($alice)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Espresso')
            ->assertDontSee('Mystery Novel');

        $this->actingAs($alice)
            ->get(route('sales.index'))
            ->assertOk()
            ->assertDontSee('INV-00001');

        // Alice is forbidden from viewing/editing/deleting Bob's records
        $this->actingAs($alice)->get(route('categories.edit', $bobCategory))->assertForbidden();
        $this->actingAs($alice)->delete(route('categories.destroy', $bobCategory))->assertForbidden();
        $this->actingAs($alice)->get(route('products.edit', $bobProduct))->assertForbidden();
        $this->actingAs($alice)->patch(route('products.stock.update', $bobProduct), ['stock' => 99])->assertForbidden();
        $this->actingAs($alice)->delete(route('products.destroy', $bobProduct))->assertForbidden();
        $this->actingAs($alice)->get(route('sales.show', $bobSale))->assertForbidden();
        $this->actingAs($alice)->get(route('sales.receipt', $bobSale))->assertForbidden();

        // Alice cannot create a product in Bob's category or checkout Bob's product
        $this->actingAs($alice)
            ->post(route('products.store'), [
                'category_id' => $bobCategory->id,
                'name' => 'Cross Tenant Item',
                'price' => 10,
                'stock' => 5,
                'low_stock_threshold' => 2,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('category_id');

        $this->actingAs($alice)
            ->post(route('pos.checkout'), [
                'items' => [['product_id' => $bobProduct->id, 'quantity' => 1]],
                'payment_method' => 'cash',
                'amount_paid' => 50,
            ])
            ->assertSessionHasErrors('items.0.product_id');

        // Same category name is allowed across different accounts
        $this->actingAs($bob)
            ->post(route('categories.store'), ['name' => 'Coffee'])
            ->assertRedirect(route('categories.index'));

        $this->assertSame(10, $bobProduct->fresh()->stock);
        $this->assertSame(20, $aliceProduct->fresh()->stock);
    }
}
