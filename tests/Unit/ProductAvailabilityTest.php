<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_stock_statuses_respect_custom_threshold_and_active_flag(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'user_id' => $user->id,
            'name' => 'General',
        ]);

        $inStock = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Notebook',
            'price' => 10,
            'stock' => 15,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        $lowStock = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Pen Set',
            'price' => 8,
            'stock' => 5,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        $outOfStock = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Marker',
            'price' => 4,
            'stock' => 0,
            'low_stock_threshold' => 3,
            'is_active' => true,
        ]);

        $inactive = Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Archived Item',
            'price' => 12,
            'stock' => 20,
            'low_stock_threshold' => 5,
            'is_active' => false,
        ]);

        $this->assertSame('in_stock', $inStock->stockStatus());
        $this->assertTrue($inStock->isAvailableForSale());

        $this->assertSame('low_stock', $lowStock->stockStatus());
        $this->assertTrue($lowStock->isAvailableForSale());

        $this->assertSame('out_of_stock', $outOfStock->stockStatus());
        $this->assertFalse($outOfStock->isAvailableForSale());

        $this->assertSame('inactive', $inactive->stockStatus());
        $this->assertFalse($inactive->isAvailableForSale());
    }

    public function test_user_currency_formatting(): void
    {
        $usdUser = User::factory()->create(['currency_symbol' => '$']);
        $idrUser = User::factory()->create(['currency_symbol' => 'Rp']);

        $this->assertSame('$1,250.50', $usdUser->formatMoney(1250.5));
        $this->assertSame('Rp 15.000', $idrUser->formatMoney(15000));
    }
}
