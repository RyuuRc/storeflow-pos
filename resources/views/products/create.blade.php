@extends('layouts.app')

@section('title', __('New Product'))
@section('page-title', __('New Product'))
@section('page-subtitle', __('Add an item to your inventory catalog'))

@section('content')
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card card-sf">
            <div class="card-body p-4">
                @if ($categories->isEmpty())
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ __('Please create a category before adding products.') }}
                        <a href="{{ route('categories.create') }}" class="alert-link">{{ __('New Category') }}</a>
                    </div>
                @endif

                <form method="POST" action="{{ route('products.store') }}">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="name" class="form-label fw-semibold">{{ __('Product Name') }} <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                        </div>
                        <div class="col-md-5">
                            <label for="sku" class="form-label fw-semibold">{{ __('SKU / Code') }} <span class="text-muted fw-normal">{{ __('(optional)') }}</span></label>
                            <input type="text" id="sku" name="sku" value="{{ old('sku') }}" class="form-control @error('sku') is-invalid @enderror" placeholder="PRD-001">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-semibold">{{ __('Category') }} <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">{{ __('Select category...') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="price" class="form-label fw-semibold">{{ __('Price') }} ({{ auth()->user()->currencySymbol() }}) <span class="text-danger">*</span></label>
                            <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="stock" class="form-label fw-semibold">{{ __('Initial Stock') }} <span class="text-danger">*</span></label>
                            <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" class="form-control @error('stock') is-invalid @enderror" required>
                        </div>
                        <div class="col-md-6">
                            <label for="low_stock_threshold" class="form-label fw-semibold">{{ __('Low Stock Alert Threshold') }} <span class="text-danger">*</span></label>
                            <input type="number" id="low_stock_threshold" name="low_stock_threshold" value="{{ old('low_stock_threshold', 5) }}" min="0" class="form-control @error('low_stock_threshold') is-invalid @enderror" required>
                            <div class="form-text">{{ __('Alert triggers when stock is at or below this number.') }}</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">{{ __('Description') }} <span class="text-muted fw-normal">{{ __('(optional)') }}</span></label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
                        <label class="form-check-label fw-semibold" for="is_active">{{ __('Active (available in Point of Sale)') }}</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-sf-primary" @disabled($categories->isEmpty())>
                            <i class="bi bi-check2 me-1"></i> {{ __('Save Product') }}
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
