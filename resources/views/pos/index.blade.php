@extends('layouts.app')

@section('title', __('Point of Sale'))
@section('page-title', __('Point of Sale'))
@section('page-subtitle', __('Ring up items, apply discounts, and issue receipts'))

@section('content')
<div class="row g-4">
    {{-- Left Column: Product Grid --}}
    <div class="col-12 col-lg-7 col-xl-8">
        <div class="card card-sf mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-12 col-md-7">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="posSearchInput" value="{{ $search }}" class="form-control" placeholder="{{ __('Search product name or SKU...') }}">
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-md-end">
                        <span class="text-muted small">{{ __('Showing') }} <strong id="visibleCount">{{ $products->count() }}</strong> {{ __('active item(s)') }}</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2" id="categoryFilterPills">
                    <button type="button" class="btn btn-sm btn-sf-primary category-pill active" data-category="all">
                        {{ __('All Categories') }}
                    </button>
                    @foreach ($categories as $category)
                        <button type="button" class="btn btn-sm btn-outline-secondary category-pill" data-category="{{ $category->id }}">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3" id="posProductGrid">
            @forelse ($products as $item)
                @php
                    $isAvailable = $item->stock > 0;
                @endphp
                <div class="col pos-product-col" data-search="{{ strtolower($item->name.' '.($item->sku ?? '')) }}" data-category="{{ $item->category_id }}">
                    <div class="card card-sf h-100 pos-product-card {{ $isAvailable ? '' : 'pos-disabled' }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge text-bg-light border text-truncate" style="max-width: 135px;">
                                    {{ $item->category?->name }}
                                </span>
                                <span class="badge {{ $item->stockStatusBadgeClass() }}">
                                    {{ $item->stockStatusLabel() }}
                                </span>
                            </div>

                            <h3 class="h6 fw-bold mb-1">{{ $item->name }}</h3>
                            @if ($item->sku)
                                <div class="text-muted small mb-1" style="font-size: 0.72rem;">SKU: {{ $item->sku }}</div>
                            @endif
                            @if ($item->description)
                                <p class="text-muted small mb-2" style="font-size: 0.78rem;">{{ \Illuminate\Support\Str::limit($item->description, 60) }}</p>
                            @endif

                            <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fw-bold text-dark">{{ auth()->user()->formatMoney($item->price) }}</div>
                                    <div class="small text-muted">{{ __('Stock') }}: <span class="fw-semibold">{{ $item->stock }}</span></div>
                                </div>
                                <button
                                    type="button"
                                    class="btn btn-sm {{ $isAvailable ? 'btn-sf-primary' : 'btn-secondary' }} add-to-cart-btn"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $item->name }}"
                                    data-price="{{ (float) $item->price }}"
                                    data-stock="{{ $item->stock }}"
                                    @disabled(! $isAvailable)
                                >
                                    <i class="bi bi-plus-lg"></i> {{ __('Add') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        {{ __('No active products yet.') }} <a href="{{ route('products.create') }}" class="alert-link">{{ __('Add your first product') }}</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Right Column: Cart & Payment --}}
    <div class="col-12 col-lg-5 col-xl-4">
        <div class="card card-sf sticky-lg-top" style="top: 76px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-cart3 me-2 text-primary"></i>{{ __('Current Order') }}</h2>
                <button type="button" id="clearCartBtn" class="btn btn-sm btn-outline-danger d-none">
                    <i class="bi bi-trash"></i> {{ __('Clear') }}
                </button>
            </div>

            <form method="POST" action="{{ route('pos.checkout') }}" id="checkoutForm">
                @csrf
                <div id="hiddenCartInputs"></div>

                <div class="card-body">
                    <div id="cartEmptyState" class="text-center text-muted py-4">
                        <i class="bi bi-basket fs-2 d-block mb-2 opacity-50"></i>
                        <div class="small">{{ __('Your cart is empty.') }}<br>{{ __('Click Add on any product to start.') }}</div>
                    </div>

                    <div id="cartItemsContainer" class="d-none mb-3" style="max-height: 260px; overflow-y: auto;">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('Item') }}</th>
                                    <th class="text-center" style="width: 105px;">{{ __('Qty') }}</th>
                                    <th class="text-end">{{ __('Subtotal') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cartTableBody"></tbody>
                        </table>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">{{ __('Subtotal') }}</span>
                        <span class="fw-semibold" id="summarySubtotal"></span>
                    </div>

                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-6">
                            <label for="discountPercent" class="form-label small text-muted mb-0">{{ __('Discount (%)') }}</label>
                        </div>
                        <div class="col-6">
                            <div class="input-group input-group-sm">
                                <input type="number" id="discountPercent" name="discount_percent" value="{{ old('discount_percent', 0) }}" min="0" max="100" step="1" class="form-control text-end">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">{{ __('Discount Amount') }}</span>
                        <span class="text-danger fw-semibold" id="summaryDiscount"></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-3 bg-light mb-3">
                        <span class="fw-bold">{{ __('Total Due') }}</span>
                        <span class="h5 fw-bold text-primary mb-0" id="summaryTotal"></span>
                    </div>

                    {{-- Payment Method --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">{{ __('Payment Method') }}</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="payment_method" id="methodCash" value="cash" @checked(old('payment_method', 'cash') === 'cash')>
                            <label class="btn btn-outline-secondary btn-sm" for="methodCash">
                                <i class="bi bi-cash-stack me-1"></i> {{ __('Cash') }}
                            </label>

                            <input type="radio" class="btn-check" name="payment_method" id="methodCard" value="card" @checked(old('payment_method') === 'card')>
                            <label class="btn btn-outline-secondary btn-sm" for="methodCard">
                                <i class="bi bi-credit-card me-1"></i> {{ __('Card') }}
                            </label>

                            <input type="radio" class="btn-check" name="payment_method" id="methodDigital" value="digital" @checked(old('payment_method') === 'digital')>
                            <label class="btn btn-outline-secondary btn-sm" for="methodDigital">
                                <i class="bi bi-qr-code-scan me-1"></i> {{ __('QR / Wallet') }}
                            </label>
                        </div>
                    </div>

                    {{-- Cash Section --}}
                    <div id="cashSection" class="mb-3">
                        <label for="amountPaid" class="form-label fw-semibold small">{{ __('Cash Tendered') }} ({{ auth()->user()->currencySymbol() }})</label>
                        <input type="number" id="amountPaid" name="amount_paid" value="{{ old('amount_paid', 0) }}" min="0" step="0.01" class="form-control mb-2">

                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-mode="exact">{{ __('Exact') }}</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-mode="round10">{{ __('Next 10') }}</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-mode="round50">{{ __('Next 50') }}</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-mode="round100">{{ __('Next 100') }}</button>
                        </div>

                        <div class="d-flex justify-content-between small p-2 rounded border bg-white">
                            <span class="text-muted">{{ __('Change') }}</span>
                            <span class="fw-bold" id="summaryChange"></span>
                        </div>
                        <div id="cashWarning" class="text-danger small mt-1 d-none">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ __('Amount tendered is less than total due.') }}
                        </div>
                    </div>

                    {{-- Card / Digital Confirmation --}}
                    <div id="digitalSection" class="mb-3 d-none">
                        <div class="p-3 rounded-3 border bg-light small">
                            <div class="fw-semibold mb-1"><i class="bi bi-shield-check me-1"></i> {{ __('Non-Cash Payment') }}</div>
                            <p class="text-muted mb-2">{{ __("Confirm that the customer's card or QR/e-wallet payment succeeded for the exact total amount.") }}</p>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="digitalConfirmed" name="digital_confirmed" value="1" @checked(old('digital_confirmed'))>
                                <label class="form-check-label fw-semibold" for="digitalConfirmed">
                                    {{ __('Payment received') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label small text-muted mb-1">{{ __('Order note') }} <span class="fw-normal">{{ __('(optional)') }}</span></label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes') }}" class="form-control form-control-sm">
                    </div>

                    <button type="submit" id="checkoutBtn" class="btn btn-sf-primary w-100 py-2 fw-semibold" disabled>
                        <i class="bi bi-check2-circle me-1"></i> {{ __('Complete Sale') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $productCatalog = $products->keyBy('id')->map(function ($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'price' => (float) $p->price,
            'stock' => (int) $p->stock,
        ];
    });
@endphp
<script>
document.addEventListener('DOMContentLoaded', () => {
    const storageKey = 'storeflow_cart_{{ auth()->id() }}';
    const currency = @json(auth()->user()->currencySymbol());
    const productCatalog = @json($productCatalog);

    const formatMoney = (value) => {
        const num = Number(value || 0);
        return currency === 'Rp'
            ? 'Rp ' + Math.round(num).toLocaleString('id-ID')
            : currency + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };

    let cart = {};
    try {
        const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
        Object.entries(saved).forEach(([id, item]) => {
            if (productCatalog[id] && productCatalog[id].stock > 0) {
                cart[id] = {
                    id: Number(id),
                    name: productCatalog[id].name,
                    price: productCatalog[id].price,
                    stock: productCatalog[id].stock,
                    qty: Math.min(Number(item.qty) || 1, productCatalog[id].stock)
                };
            }
        });
    } catch (e) {
        cart = {};
    }

    const searchInput = document.getElementById('posSearchInput');
    const categoryPills = document.querySelectorAll('.category-pill');
    const productCols = document.querySelectorAll('.pos-product-col');
    const visibleCountEl = document.getElementById('visibleCount');

    const cartEmptyState = document.getElementById('cartEmptyState');
    const cartItemsContainer = document.getElementById('cartItemsContainer');
    const cartTableBody = document.getElementById('cartTableBody');
    const hiddenCartInputs = document.getElementById('hiddenCartInputs');
    const clearCartBtn = document.getElementById('clearCartBtn');

    const discountInput = document.getElementById('discountPercent');
    const amountPaidInput = document.getElementById('amountPaid');
    const methodCash = document.getElementById('methodCash');
    const methodCard = document.getElementById('methodCard');
    const methodDigital = document.getElementById('methodDigital');
    const cashSection = document.getElementById('cashSection');
    const digitalSection = document.getElementById('digitalSection');
    const digitalConfirmed = document.getElementById('digitalConfirmed');
    const checkoutBtn = document.getElementById('checkoutBtn');

    const summarySubtotal = document.getElementById('summarySubtotal');
    const summaryDiscount = document.getElementById('summaryDiscount');
    const summaryTotal = document.getElementById('summaryTotal');
    const summaryChange = document.getElementById('summaryChange');
    const cashWarning = document.getElementById('cashWarning');

    let selectedCategory = 'all';

    const saveCart = () => localStorage.setItem(storageKey, JSON.stringify(cart));

    const filterProducts = () => {
        const keyword = (searchInput.value || '').trim().toLowerCase();
        let count = 0;

        productCols.forEach((col) => {
            const haystack = col.dataset.search || '';
            const category = col.dataset.category || '';
            const matchName = keyword === '' || haystack.includes(keyword);
            const matchCategory = selectedCategory === 'all' || category === selectedCategory;

            if (matchName && matchCategory) {
                col.classList.remove('d-none');
                count++;
            } else {
                col.classList.add('d-none');
            }
        });

        visibleCountEl.textContent = count;
    };

    const getCurrentTotal = () => {
        const items = Object.values(cart);
        const subtotal = items.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const discountPercent = Math.min(100, Math.max(0, Number(discountInput.value || 0)));
        const discountAmount = Math.round(subtotal * (discountPercent / 100) * 100) / 100;
        return {
            subtotal,
            discountAmount,
            total: Math.max(0, Math.round((subtotal - discountAmount) * 100) / 100),
            items,
        };
    };

    const calculateTotals = () => {
        const { subtotal, discountAmount, total, items } = getCurrentTotal();

        summarySubtotal.textContent = formatMoney(subtotal);
        summaryDiscount.textContent = '- ' + formatMoney(discountAmount);
        summaryTotal.textContent = formatMoney(total);

        const isCash = methodCash.checked;
        cashSection.classList.toggle('d-none', !isCash);
        digitalSection.classList.toggle('d-none', isCash);

        if (items.length === 0) {
            checkoutBtn.disabled = true;
            summaryChange.textContent = formatMoney(0);
            cashWarning.classList.add('d-none');
            return;
        }

        if (isCash) {
            const paid = Number(amountPaidInput.value || 0);
            const change = Math.round((paid - total) * 100) / 100;
            if (paid < total) {
                summaryChange.textContent = formatMoney(0);
                summaryChange.classList.remove('text-success');
                summaryChange.classList.add('text-danger');
                cashWarning.classList.remove('d-none');
                checkoutBtn.disabled = true;
            } else {
                summaryChange.textContent = formatMoney(change);
                summaryChange.classList.remove('text-danger');
                summaryChange.classList.add('text-success');
                cashWarning.classList.add('d-none');
                checkoutBtn.disabled = false;
            }
        } else {
            cashWarning.classList.add('d-none');
            checkoutBtn.disabled = !digitalConfirmed.checked;
        }
    };

    const renderCart = () => {
        const items = Object.values(cart);
        cartTableBody.innerHTML = '';
        hiddenCartInputs.innerHTML = '';

        if (items.length === 0) {
            cartEmptyState.classList.remove('d-none');
            cartItemsContainer.classList.add('d-none');
            clearCartBtn.classList.add('d-none');
        } else {
            cartEmptyState.classList.add('d-none');
            cartItemsContainer.classList.remove('d-none');
            clearCartBtn.classList.remove('d-none');

            items.forEach((item, index) => {
                const lineSubtotal = item.price * item.qty;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <div class="fw-semibold text-truncate" style="max-width: 120px;" title="${item.name}">${item.name}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">${formatMoney(item.price)}</div>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary cart-dec" data-id="${item.id}">-</button>
                            <span class="btn btn-light disabled text-dark fw-semibold px-2">${item.qty}</span>
                            <button type="button" class="btn btn-outline-secondary cart-inc" data-id="${item.id}" ${item.qty >= item.stock ? 'disabled' : ''}>+</button>
                        </div>
                    </td>
                    <td class="text-end fw-semibold">${formatMoney(lineSubtotal)}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-link text-danger p-0 cart-remove" data-id="${item.id}" title="Remove">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </td>
                `;
                cartTableBody.appendChild(tr);

                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = `items[${index}][product_id]`;
                inputId.value = item.id;

                const inputQty = document.createElement('input');
                inputQty.type = 'hidden';
                inputQty.name = `items[${index}][quantity]`;
                inputQty.value = item.qty;

                hiddenCartInputs.appendChild(inputId);
                hiddenCartInputs.appendChild(inputQty);
            });
        }

        saveCart();
        calculateTotals();
    };

    document.querySelectorAll('.add-to-cart-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const stock = Number(btn.dataset.stock);
            if (stock <= 0) return;

            if (!cart[id]) {
                cart[id] = {
                    id: Number(id),
                    name: btn.dataset.name,
                    price: Number(btn.dataset.price),
                    stock: stock,
                    qty: 1
                };
            } else if (cart[id].qty < stock) {
                cart[id].qty += 1;
            }
            renderCart();
        });
    });

    cartTableBody.addEventListener('click', (event) => {
        const incBtn = event.target.closest('.cart-inc');
        const decBtn = event.target.closest('.cart-dec');
        const removeBtn = event.target.closest('.cart-remove');

        if (incBtn) {
            const id = incBtn.dataset.id;
            if (cart[id] && cart[id].qty < cart[id].stock) {
                cart[id].qty += 1;
                renderCart();
            }
        } else if (decBtn) {
            const id = decBtn.dataset.id;
            if (cart[id]) {
                if (cart[id].qty > 1) {
                    cart[id].qty -= 1;
                } else {
                    delete cart[id];
                }
                renderCart();
            }
        } else if (removeBtn) {
            delete cart[removeBtn.dataset.id];
            renderCart();
        }
    });

    clearCartBtn.addEventListener('click', () => {
        cart = {};
        renderCart();
    });

    searchInput.addEventListener('input', filterProducts);

    categoryPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            categoryPills.forEach((p) => {
                p.classList.remove('btn-sf-primary', 'active');
                p.classList.add('btn-outline-secondary');
            });
            pill.classList.remove('btn-outline-secondary');
            pill.classList.add('btn-sf-primary', 'active');
            selectedCategory = pill.dataset.category;
            filterProducts();
        });
    });

    document.querySelectorAll('.quick-cash-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const { total } = getCurrentTotal();
            const mode = btn.dataset.mode;
            if (mode === 'exact') {
                amountPaidInput.value = total.toFixed(2);
            } else if (mode === 'round10') {
                amountPaidInput.value = (Math.ceil(total / 10) * 10 || 10).toFixed(2);
            } else if (mode === 'round50') {
                amountPaidInput.value = (Math.ceil(total / 50) * 50 || 50).toFixed(2);
            } else if (mode === 'round100') {
                amountPaidInput.value = (Math.ceil(total / 100) * 100 || 100).toFixed(2);
            }
            calculateTotals();
        });
    });

    [discountInput, amountPaidInput, methodCash, methodCard, methodDigital, digitalConfirmed].forEach((el) => {
        el.addEventListener('input', calculateTotals);
        el.addEventListener('change', calculateTotals);
    });

    filterProducts();
    renderCart();
});
</script>
@endpush
