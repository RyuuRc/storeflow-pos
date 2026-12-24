<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category_id');

        $categories = Category::query()->ownedBy($user)->orderBy('name')->get();

        $products = Product::query()
            ->ownedBy($user)
            ->with('category')
            ->availableForPos()
            ->when($search !== '', function ($query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function ($subQuery) use ($needle): void {
                    $subQuery
                        ->whereRaw('LOWER(name) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(COALESCE(sku, \'\')) LIKE ?', [$needle]);
                });
            })
            ->when($categoryId, function ($query) use ($categoryId): void {
                $query->where('category_id', $categoryId);
            })
            ->orderByDesc('stock')
            ->orderBy('name')
            ->get();

        return view('pos.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('user_id', $user->id),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'payment_method' => ['required', Rule::in(['cash', 'card', 'digital'])],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
            'digital_confirmed' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'items.required' => 'Your cart is empty.',
            'items.min' => 'Add at least one product before completing checkout.',
        ]);

        $mergedItems = [];
        foreach ($validated['items'] as $item) {
            $productId = (int) $item['product_id'];
            $quantity = (int) $item['quantity'];
            $mergedItems[$productId] = ($mergedItems[$productId] ?? 0) + $quantity;
        }

        $sale = DB::transaction(function () use ($request, $user, $validated, $mergedItems): Sale {
            $productMap = Product::query()
                ->ownedBy($user)
                ->whereIn('id', array_keys($mergedItems))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;
            $preparedLines = [];

            foreach ($mergedItems as $productId => $quantity) {
                /** @var Product|null $product */
                $product = $productMap->get($productId);

                if ($product === null) {
                    throw ValidationException::withMessages([
                        'items' => 'One of the selected products could not be found in your store.',
                    ]);
                }

                if (! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => '"'.$product->name.'" is currently inactive and cannot be sold.',
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => 'Insufficient stock for "'.$product->name.'" ('.$product->stock.' remaining).',
                    ]);
                }

                $unitPrice = (float) $product->price;
                $lineSubtotal = round($unitPrice * $quantity, 2);
                $subtotal += $lineSubtotal;

                $preparedLines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discountPercent = (float) ($validated['discount_percent'] ?? 0);
            $discountAmount = round($subtotal * ($discountPercent / 100), 2);
            $total = max(0.0, round($subtotal - $discountAmount, 2));
            $paymentMethod = $validated['payment_method'];

            if ($paymentMethod === 'cash') {
                $amountPaid = round((float) ($validated['amount_paid'] ?? 0), 2);
                if ($amountPaid < $total) {
                    throw ValidationException::withMessages([
                        'amount_paid' => 'Cash tendered ('.$user->formatMoney($amountPaid).') is less than the total due ('.$user->formatMoney($total).').',
                    ]);
                }
                $changeAmount = round($amountPaid - $total, 2);
            } else {
                if (! $request->boolean('digital_confirmed')) {
                    throw ValidationException::withMessages([
                        'digital_confirmed' => 'Please confirm that the payment has been received before completing checkout.',
                    ]);
                }
                $amountPaid = $total;
                $changeAmount = 0.0;
            }

            $sale = Sale::query()->create([
                'user_id' => $user->id,
                'invoice_number' => Sale::nextInvoiceNumberFor($user),
                'sold_at' => now(),
                'subtotal' => $subtotal,
                'discount' => $discountAmount,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedLines as $line) {
                /** @var Product $product */
                $product = $line['product'];

                SaleItem::query()->create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $product->decrement('stock', $line['quantity']);
            }

            return $sale;
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', __('Sale :invoice completed successfully! Your receipt is ready.', ['invoice' => $sale->invoice_number]));
    }
}
