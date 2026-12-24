@extends('layouts.print')

@section('title', __('Sales Receipt') . ' ' . $sale->invoice_number)

@section('content')
<div class="container" style="max-width: 420px;">
    <div class="d-flex justify-content-between gap-2 mb-3 no-print">
        <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-dark">
            <i class="bi bi-printer me-1"></i> {{ __('Print Receipt') }}
        </button>
    </div>

    <div class="card print-sheet border shadow-sm">
        <div class="card-body p-4" style="font-family: 'Courier New', Courier, monospace; font-size: 0.88rem;">
            <div class="text-center mb-3">
                <div class="fw-bold fs-5 text-uppercase">{{ auth()->user()->displayStoreName() }}</div>
                <div class="small text-muted">{{ __('Sales Receipt') }}</div>
            </div>

            <div class="border-top border-bottom border-dark py-2 mb-3 small">
                <div class="d-flex justify-content-between">
                    <span>{{ __('Invoice') }}</span>
                    <span>{{ $sale->invoice_number }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>{{ __('Date') }}</span>
                    <span>{{ $sale->sold_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>

            <div class="mb-3">
                @foreach ($sale->items as $item)
                    <div class="mb-2">
                        <div class="fw-bold">{{ $item->product_name }}</div>
                        <div class="d-flex justify-content-between">
                            <span>{{ $item->quantity }} x {{ auth()->user()->formatMoney($item->unit_price) }}</span>
                            <span>{{ auth()->user()->formatMoney($item->subtotal) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-top border-dark pt-2 mb-3">
                <div class="d-flex justify-content-between">
                    <span>{{ __('Subtotal') }}</span>
                    <span>{{ auth()->user()->formatMoney($sale->subtotal) }}</span>
                </div>
                @if ((float) $sale->discount > 0)
                    <div class="d-flex justify-content-between">
                        <span>{{ __('Discount') }}</span>
                        <span>- {{ auth()->user()->formatMoney($sale->discount) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between fw-bold fs-6 mt-1 pt-1 border-top">
                    <span>{{ strtoupper(__('Total')) }}</span>
                    <span>{{ auth()->user()->formatMoney($sale->total) }}</span>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <span>{{ __('Paid') }} ({{ $sale->paymentMethodLabel() }})</span>
                    <span>{{ auth()->user()->formatMoney($sale->amount_paid) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>{{ __('Change') }}</span>
                    <span>{{ auth()->user()->formatMoney($sale->change_amount) }}</span>
                </div>
            </div>

            @if ($sale->notes)
                <div class="border-top pt-2 mb-3 small">
                    <strong>{{ __('Note:') }}</strong> {{ $sale->notes }}
                </div>
            @endif

            <div class="text-center border-top pt-3 small">
                <div>{{ __('Thank you for your business!') }}</div>
                <div class="text-muted">{{ __('Powered by StoreFlow POS') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
