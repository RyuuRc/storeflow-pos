@extends('layouts.app')

@section('title', __('Products & Stock'))
@section('page-title', __('Products & Stock'))
@section('page-subtitle', __('Manage your catalog, pricing, and inventory levels'))

@section('content')
<div class="card card-sf">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" action="{{ route('products.index') }}" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="{{ __('Search name or SKU...') }}" style="width: 195px;">
            <select name="category_id" class="form-select form-select-sm" style="width: 170px;">
                <option value="">{{ __('All Categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select-sm" style="width: 155px;">
                <option value="">{{ __('All Statuses') }}</option>
                <option value="in_stock" @selected($status === 'in_stock')>{{ __('In Stock') }}</option>
                <option value="low_stock" @selected($status === 'low_stock')>{{ __('Low Stock') }}</option>
                <option value="out_of_stock" @selected($status === 'out_of_stock')>{{ __('Out of Stock') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ __('Inactive') }}</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-funnel"></i> {{ __('Filter') }}
            </button>
            @if ($search !== '' || $categoryId || $status !== '')
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-link text-decoration-none">{{ __('Reset') }}</a>
            @endif
        </form>

        <a href="{{ route('products.create') }}" class="btn btn-sm btn-sf-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('New Product') }}
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">{{ __('Product') }}</th>
                        <th>{{ __('SKU') }}</th>
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Stock') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-end pe-3" style="width: 120px;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold">{{ $product->name }}</div>
                                @if ($product->description)
                                    <div class="text-muted text-truncate" style="max-width: 240px; font-size: 0.75rem;">{{ $product->description }}</div>
                                @endif
                            </td>
                            <td class="text-muted">{{ $product->sku ?: '—' }}</td>
                            <td><span class="badge text-bg-light border">{{ $product->category?->name }}</span></td>
                            <td class="fw-semibold">{{ auth()->user()->formatMoney($product->price) }}</td>
                            <td>
                                <form method="POST" action="{{ route('products.stock.update', $product) }}" class="d-inline-flex align-items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="stock" value="{{ $product->stock }}" min="0" class="form-control form-control-sm" style="width: 72px;" aria-label="Stock for {{ $product->name }}">
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="{{ __('Quick Restock') }}">
                                        <i class="bi bi-check2"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <span class="badge {{ $product->stockStatusBadgeClass() }}">{{ $product->stockStatusLabel() }}</span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('{{ __('Delete') }} {{ addslashes($product->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                {{ __('No products found.') }} <a href="{{ route('products.create') }}">{{ __('Add your first product') }}</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($products->hasPages())
        <div class="card-footer bg-white">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
