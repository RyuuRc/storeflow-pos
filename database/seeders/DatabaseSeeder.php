<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with two isolated demo stores.
     */
    public function run(): void
    {
        $this->seedCoffeeShop();
        $this->seedBookstore();
    }

    private function seedCoffeeShop(): void
    {
        $alice = User::query()->updateOrCreate(
            ['email' => 'alice@storeflow.test'],
            [
                'name' => 'Alice Morgan',
                'store_name' => 'Morning Brew Coffee',
                'currency_symbol' => '$',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $espresso = Category::query()->firstOrCreate(
            ['user_id' => $alice->id, 'name' => 'Coffee & Espresso'],
            ['description' => 'Hot and iced handcrafted coffee beverages.'],
        );

        $pastry = Category::query()->firstOrCreate(
            ['user_id' => $alice->id, 'name' => 'Bakery'],
            ['description' => 'Freshly baked pastries and light bites.'],
        );

        $beans = Category::query()->firstOrCreate(
            ['user_id' => $alice->id, 'name' => 'Retail Beans'],
            ['description' => 'Whole bean and ground coffee bags.'],
        );

        $latte = Product::query()->firstOrCreate(
            ['user_id' => $alice->id, 'name' => 'Cafe Latte'],
            [
                'category_id' => $espresso->id,
                'sku' => 'COF-001',
                'price' => 4.75,
                'stock' => 45,
                'low_stock_threshold' => 10,
                'description' => 'Double shot espresso with steamed milk.',
                'is_active' => true,
            ],
        );

        $coldBrew = Product::query()->firstOrCreate(
            ['user_id' => $alice->id, 'name' => 'Cold Brew'],
            [
                'category_id' => $espresso->id,
                'sku' => 'COF-002',
                'price' => 5.25,
                'stock' => 4,
                'low_stock_threshold' => 8,
                'description' => 'Slow-steeped chilled house blend.',
                'is_active' => true,
            ],
        );

        $croissant = Product::query()->firstOrCreate(
            ['user_id' => $alice->id, 'name' => 'Butter Croissant'],
            [
                'category_id' => $pastry->id,
                'sku' => 'BAK-001',
                'price' => 3.50,
                'stock' => 22,
                'low_stock_threshold' => 5,
                'description' => 'Flaky golden French-style croissant.',
                'is_active' => true,
            ],
        );

        Product::query()->firstOrCreate(
            ['user_id' => $alice->id, 'name' => 'House Roast 250g'],
            [
                'category_id' => $beans->id,
                'sku' => 'BEN-001',
                'price' => 14.00,
                'stock' => 0,
                'low_stock_threshold' => 5,
                'description' => 'Medium roast single-origin Arabica.',
                'is_active' => true,
            ],
        );

        if ($alice->sales()->count() === 0) {
            $this->createSale($alice, 'INV-00001', now()->subDays(2)->setTime(9, 15), 'card', 0, [
                ['product' => $latte, 'quantity' => 2],
                ['product' => $croissant, 'quantity' => 1],
            ]);

            $this->createSale($alice, 'INV-00002', now()->subDay()->setTime(14, 40), 'cash', 10, [
                ['product' => $coldBrew, 'quantity' => 2],
                ['product' => $latte, 'quantity' => 1],
            ]);

            $this->createSale($alice, 'INV-00003', now()->subHours(2), 'digital', 0, [
                ['product' => $latte, 'quantity' => 3],
                ['product' => $croissant, 'quantity' => 2],
            ]);
        }
    }

    private function seedBookstore(): void
    {
        $bob = User::query()->updateOrCreate(
            ['email' => 'bob@storeflow.test'],
            [
                'name' => 'Bob Carter',
                'store_name' => 'Chapter & Page Books',
                'currency_symbol' => '$',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $fiction = Category::query()->firstOrCreate(
            ['user_id' => $bob->id, 'name' => 'Fiction'],
            ['description' => 'Novels, short stories, and contemporary fiction.'],
        );

        $stationery = Category::query()->firstOrCreate(
            ['user_id' => $bob->id, 'name' => 'Stationery'],
            ['description' => 'Notebooks, pens, and desk accessories.'],
        );

        $novel = Product::query()->firstOrCreate(
            ['user_id' => $bob->id, 'name' => 'Hardcover Mystery Novel'],
            [
                'category_id' => $fiction->id,
                'sku' => 'BK-101',
                'price' => 24.00,
                'stock' => 16,
                'low_stock_threshold' => 4,
                'description' => 'Bestselling hardcover edition.',
                'is_active' => true,
            ],
        );

        $notebook = Product::query()->firstOrCreate(
            ['user_id' => $bob->id, 'name' => 'Dotted Journal A5'],
            [
                'category_id' => $stationery->id,
                'sku' => 'ST-201',
                'price' => 12.50,
                'stock' => 3,
                'low_stock_threshold' => 5,
                'description' => '160gsm archival paper dot-grid notebook.',
                'is_active' => true,
            ],
        );

        if ($bob->sales()->count() === 0) {
            $this->createSale($bob, 'INV-00001', now()->subDay()->setTime(16, 20), 'card', 0, [
                ['product' => $novel, 'quantity' => 1],
                ['product' => $notebook, 'quantity' => 2],
            ]);
        }
    }

    /**
     * @param  array<int, array{product: Product, quantity: int}>  $lines
     */
    private function createSale(
        User $user,
        string $invoiceNumber,
        mixed $soldAt,
        string $paymentMethod,
        float $discountPercent,
        array $lines,
    ): void {
        $subtotal = 0.0;
        foreach ($lines as $line) {
            $subtotal += (float) $line['product']->price * $line['quantity'];
        }

        $discount = round($subtotal * ($discountPercent / 100), 2);
        $total = max(0.0, round($subtotal - $discount, 2));
        $amountPaid = $paymentMethod === 'cash' ? ceil($total / 10) * 10 : $total;
        $changeAmount = max(0.0, round($amountPaid - $total, 2));

        $sale = Sale::query()->create([
            'user_id' => $user->id,
            'invoice_number' => $invoiceNumber,
            'sold_at' => $soldAt,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'payment_method' => $paymentMethod,
            'amount_paid' => $amountPaid,
            'change_amount' => $changeAmount,
        ]);

        foreach ($lines as $line) {
            $product = $line['product'];
            $unitPrice = (float) $product->price;
            $qty = $line['quantity'];

            SaleItem::query()->create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $unitPrice,
                'quantity' => $qty,
                'subtotal' => round($unitPrice * $qty, 2),
            ]);
        }
    }
}
