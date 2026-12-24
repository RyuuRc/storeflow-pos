@extends('layouts.app')

@section('title', 'Sales History')
@section('page-title', 'Sales History')
@section('page-subtitle', 'All completed transactions for ' . auth()->user()->displayStoreName())

@section('content')
<div class="card card-sf">
    <div class="card-header bg-white py-3">
        <form method="GET" action="{{ route('sales.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-md-3">
                <label for="start_date" class="form-label small text-muted mb-1">From Date</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="end_date" class="form-label small text-muted mb-1">To Date</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="payment_method" class="form-label small text-muted mb-1">Payment Method</label>
                <select id="payment_method" name="payment_method" class="form-select form-select-sm">
                    <option value="">All Methods</option>
                    <option value="cash" @selected($paymentMethod === 'cash')>Cash</option>
                    <option value="card" @selected($paymentMethod === 'card')>Card</option>
                    <option value="digital" @selected($paymentMethod === 'digital')>QR / E-Wallet</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-sf-primary">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if ($startDate || $endDate || $paymentMethod !== '')
                    <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Invoice</th>
                        <th>Date &amp; Time</th>
                        <th>Items</th>
                        <th>Method</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Total</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $sale->invoice_number }}</td>
                            <td>{{ $sale->sold_at->format('M d, Y H:i') }}</td>
                            <td>{{ $sale->items->sum('quantity') }} item(s)</td>
                            <td>
                                <span class="badge {{ $sale->paymentMethodBadgeClass() }}">
                                    {{ $sale->paymentMethodLabel() }}
                                </span>
                            </td>
                            <td class="text-end text-muted">{{ auth()->user()->formatMoney($sale->discount) }}</td>
                            <td class="text-end fw-bold">{{ auth()->user()->formatMoney($sale->total) }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Print receipt">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($sales->hasPages())
        <div class="card-footer bg-white">
            {{ $sales->links() }}
        </div>
    @endif
</div>
@endsection
