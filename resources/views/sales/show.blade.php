@extends('layouts.app')

@section('title', __('Invoice') . ' ' . $sale->invoice_number)
@section('page-title', __('Invoice') . ' ' . $sale->invoice_number)
@section('page-subtitle', __('Transaction details and receipt'))

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card card-sf">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-list-ul me-2 text-primary"></i>{{ __('Order Items') }}</h2>
                <span class="badge {{ $sale->paymentMethodBadgeClass() }}">
                    {{ $sale->paymentMethodLabel() }}
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th class="ps-3">{{ __('Product') }}</th>
                                <th class="text-end">{{ __('Unit Price') }}</th>
                                <th class="text-center">{{ __('Qty') }}</th>
                                <th class="text-end pe-3">{{ __('Subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->items as $item)
                                <tr>
                                    <td class="ps-3 fw-semibold">{{ $item->product_name }}</td>
                                    <td class="text-end">{{ auth()->user()->formatMoney($item->unit_price) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end pe-3 fw-semibold">{{ auth()->user()->formatMoney($item->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($sale->notes)
                <div class="card-footer bg-light small text-muted">
                    <strong>{{ __('Note:') }}</strong> {{ $sale->notes }}
                </div>
            @endif
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card card-sf">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>{{ __('Payment Summary') }}</h2>
            </div>
            <div class="card-body">
                <dl class="row small mb-3">
                    <dt class="col-5 text-muted">{{ __('Invoice') }}</dt>
                    <dd class="col-7 fw-semibold text-end">{{ $sale->invoice_number }}</dd>

                    <dt class="col-5 text-muted">{{ __('Date') }}</dt>
                    <dd class="col-7 text-end">{{ $sale->sold_at->format('M d, Y H:i') }}</dd>

                    <dt class="col-5 text-muted">{{ __('Payment') }}</dt>
                    <dd class="col-7 text-end fw-semibold">{{ $sale->paymentMethodLabel() }}</dd>
                </dl>

                <hr>

                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">{{ __('Subtotal') }}</span>
                    <span>{{ auth()->user()->formatMoney($sale->subtotal) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">{{ __('Discount') }}</span>
                    <span class="text-danger">- {{ auth()->user()->formatMoney($sale->discount) }}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2 mb-3">
                    <span>{{ __('Total') }}</span>
                    <span class="text-primary">{{ auth()->user()->formatMoney($sale->total) }}</span>
                </div>

                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">{{ __('Amount Paid') }}</span>
                    <span class="fw-semibold">{{ auth()->user()->formatMoney($sale->amount_paid) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-4">
                    <span class="text-muted">{{ __('Change') }}</span>
                    <span class="fw-semibold text-success">{{ auth()->user()->formatMoney($sale->change_amount) }}</span>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="btn btn-sf-primary">
                        <i class="bi bi-printer me-1"></i> {{ __('Print Receipt') }}
                    </a>
                    <a href="{{ route('pos.index') }}" class="btn btn-sf-outline">
                        <i class="bi bi-cart-plus me-1"></i> {{ __('New Sale') }}
                    </a>
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> {{ __('Back to Sales History') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if (session('success'))
    @push('scripts')
    <script>
        localStorage.removeItem('storeflow_cart_{{ auth()->id() }}');
    </script>
    @endpush
@endif
