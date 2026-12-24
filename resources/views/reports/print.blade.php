@extends('layouts.print')

@section('title', __('Sales Reports') . ' — ' . auth()->user()->displayStoreName())

@section('content')
<div class="container" style="max-width: 920px;">
    <div class="d-flex justify-content-between gap-2 mb-3 no-print">
        <a href="{{ route('reports.index', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Back to Reports') }}
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-dark">
            <i class="bi bi-printer me-1"></i> {{ __('Print Report') }}
        </button>
    </div>

    <div class="card print-sheet border shadow-sm">
        <div class="card-body p-4 p-md-5">
            <div class="text-center border-bottom pb-3 mb-4">
                <h1 class="h4 fw-bold mb-1 text-uppercase">{{ auth()->user()->displayStoreName() }} — {{ __('Sales Reports') }}</h1>
                <div class="mt-2 fw-semibold">
                    {{ __('Period:') }} {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                </div>
            </div>

            <div class="row g-3 mb-4 text-center">
                <div class="col-6 col-md-3">
                    <div class="border rounded p-2">
                        <div class="small text-muted">{{ __('Total Revenue') }}</div>
                        <div class="fw-bold">{{ auth()->user()->formatMoney($totalRevenue) }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-2">
                        <div class="small text-muted">{{ __('Total Discounts') }}</div>
                        <div class="fw-bold">{{ auth()->user()->formatMoney($totalDiscount) }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-2">
                        <div class="small text-muted">{{ __('Transactions') }}</div>
                        <div class="fw-bold">{{ $transactionCount }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-2">
                        <div class="small text-muted">{{ __('Items Sold') }}</div>
                        <div class="fw-bold">{{ $totalItemsSold }}</div>
                    </div>
                </div>
            </div>

            <h2 class="h6 fw-bold mb-2">{{ __('Sales by Product') }}</h2>
            <table class="table table-bordered table-sm small mb-4">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('Product') }}</th>
                        <th class="text-center">{{ __('Qty Sold') }}</th>
                        <th class="text-end">{{ __('Revenue') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topProducts as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row['product_name'] }}</td>
                            <td class="text-center">{{ $row['quantity'] }}</td>
                            <td class="text-end">{{ auth()->user()->formatMoney($row['subtotal']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">{{ __('No product sales in this period.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <h2 class="h6 fw-bold mb-2">{{ __('Transactions') }}</h2>
            <table class="table table-bordered table-sm small mb-4">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Invoice') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Method') }}</th>
                        <th class="text-end">{{ __('Subtotal') }}</th>
                        <th class="text-end">{{ __('Discount') }}</th>
                        <th class="text-end">{{ __('Total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>{{ $sale->invoice_number }}</td>
                            <td>{{ $sale->sold_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $sale->paymentMethodLabel() }}</td>
                            <td class="text-end">{{ auth()->user()->formatMoney($sale->subtotal) }}</td>
                            <td class="text-end">{{ auth()->user()->formatMoney($sale->discount) }}</td>
                            <td class="text-end fw-semibold">{{ auth()->user()->formatMoney($sale->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">{{ __('No transactions in this period.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-between small text-muted pt-3 border-top">
                <span>{{ __('Generated:') }} {{ now()->format('Y-m-d H:i') }}</span>
                <span>{{ __('Account') }}: {{ auth()->user()->name }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
