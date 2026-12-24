<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category_id');
        $status = (string) $request->input('status', '');

        $products = Product::query()
            ->ownedBy($user)
            ->with('category')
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
            ->when($status !== '', function ($query) use ($status): void {
                match ($status) {
                    'out_of_stock' => $query->outOfStock(),
                    'low_stock' => $query->lowStock(),
                    'in_stock' => $query->where('is_active', true)->whereColumn('stock', '>', 'low_stock_threshold'),
                    'inactive' => $query->where('is_active', false),
                    default => null,
                };
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()->ownedBy($user)->orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create(Request $request): View
    {
        $categories = Category::query()->ownedBy($request->user())->orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $user->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['nullable', 'string', 'max:64'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Product::query()->create([
            'user_id' => $user->id,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'sku' => $validated['sku'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'low_stock_threshold' => $validated['low_stock_threshold'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', __('Product created successfully.'));
    }

    public function edit(Request $request, Product $product): View
    {
        $user = $request->user();
        abort_if($product->user_id !== $user->id, 403);

        $categories = Category::query()->ownedBy($user)->orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $user = $request->user();
        abort_if($product->user_id !== $user->id, 403);

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $user->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['nullable', 'string', 'max:64'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'sku' => $validated['sku'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'low_stock_threshold' => $validated['low_stock_threshold'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', __('Product updated successfully.'));
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->user_id !== $request->user()->id, 403);

        if ($product->saleItems()->exists()) {
            return redirect()
                ->route('products.index')
                ->with('error', __('This product cannot be deleted because it is referenced by existing sales records.'));
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', __('Product deleted successfully.'));
    }

    public function updateStock(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->update([
            'stock' => (int) $validated['stock'],
        ]);

        return back()->with('success', __('Stock for ":name" updated to :stock.', ['name' => $product->name, 'stock' => $validated['stock']]));
    }
}
