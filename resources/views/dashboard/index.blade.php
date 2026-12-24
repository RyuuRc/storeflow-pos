@extends('layouts.app')

@section('title', __('Dashboard'))
@section('page-title', __('Dashboard'))
@section('page-subtitle', __('Overview for :store', ['store' => auth()->user()->displayStoreName()]))

@section('content')
@if ($outOfStockCount > 0 || $lowStockCount > 0)
    <div class="alert alert-warning border-warning d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" role="alert">
        <div>
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>{{ __('Inventory Alert:') }}</strong>
            <strong>{{ $outOfStockCount }}</strong> {{ __('out of stock and') }} <strong>{{ $lowStockCount }}</strong> {{ __('running low.') }}
        </div>
        <a href="{{ route('products.index', ['status' => 'low_stock']) }}" class="btn btn-sm btn-warning fw-semibold">
            <i class="bi bi-box-seam me-1"></i> {{ __('Review Stock') }}
        </a>
    </div>
@endif

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-sf h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">{{ __("Today's Revenue") }}</div>
                        <div class="h4 fw-bold mb-0">{{ auth()->user()->formatMoney($todayRevenue) }}</div>
                    </div>
                    <span class="badge text-bg-success p-2 rounded-3"><i class="bi bi-cash-coin fs-5"></i></span>
                </div>
                <div class="small text-muted mt-2">{{ __(':count sale(s) today', ['count' => $todayTransactions]) }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-sf h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">{{ __('This Month') }}</div>
                        <div class="h4 fw-bold mb-0">{{ auth()->user()->formatMoney($monthRevenue) }}</div>
                    </div>
                    <span class="badge text-bg-primary p-2 rounded-3"><i class="bi bi-calendar2-check fs-5"></i></span>
                </div>
                <div class="small text-muted mt-2">{{ now()->translatedFormat('F Y') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-sf h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">{{ __('Active Products') }}</div>
                        <div class="h4 fw-bold mb-0">{{ $activeProductsCount }}</div>
                    </div>
                    <span class="badge text-bg-info p-2 rounded-3"><i class="bi bi-box-seam fs-5"></i></span>
                </div>
                <div class="small text-muted mt-2">
                    <a href="{{ route('products.index') }}" class="text-decoration-none">{{ __('Manage catalog') }} &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-sf h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">{{ __('Needs Restock') }}</div>
                        <div class="h4 fw-bold mb-0">{{ $outOfStockCount + $lowStockCount }}</div>
                    </div>
                    <span class="badge text-bg-danger p-2 rounded-3"><i class="bi bi-exclamation-octagon fs-5"></i></span>
                </div>
                <div class="small text-muted mt-2">{{ __(':empty empty, :low low', ['empty' => $outOfStockCount, 'low' => $lowStockCount]) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- 7-Day Revenue Chart --}}
    <div class="col-12 col-lg-7">
        <div class="card card-sf h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-bar-chart-line me-2 text-primary"></i>{{ __('7-Day Revenue Trend') }}</h2>
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Full Report') }}</a>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="140"></canvas>
            </div>
        </div>
    </div>

    {{-- Low Stock Alerts --}}
    <div class="col-12 col-lg-5">
        <div class="card card-sf h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-bell me-2 text-danger"></i>{{ __('Low Stock Alerts') }}</h2>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('All Products') }}</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">{{ __('Product') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-end pe-3">{{ __('Quick Restock') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($alertProducts as $item)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold">{{ $item->name }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $item->category?->name }}</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $item->stockStatusBadgeClass() }}">
                                            {{ $item->stockStatusLabel() }} ({{ $item->stock }})
                                        </span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <form method="POST" action="{{ route('products.stock.update', $item) }}" class="d-inline-flex gap-1 align-items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="stock" value="{{ $item->stock }}" min="0" class="form-control form-control-sm" style="width: 68px;" aria-label="Stock for {{ $item->name }}">
                                            <button type="submit" class="btn btn-sm btn-outline-primary" title="{{ __('Quick Restock') }}">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <i class="bi bi-check2-circle text-success fs-4 d-block mb-1"></i>
                                        {{ __('All active products are well stocked.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Sales --}}
<div class="card card-sf">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>{{ __('Recent Sales') }}</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('View All') }}</a>
            <a href="{{ route('pos.index') }}" class="btn btn-sm btn-sf-primary">{{ __('Open POS') }}</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">{{ __('Invoice') }}</th>
                        <th>{{ __('Date & Time') }}</th>
                        <th>{{ __('Items') }}</th>
                        <th>{{ __('Payment') }}</th>
                        <th class="text-end pe-3">{{ __('Total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentSales as $sale)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('sales.show', $sale) }}" class="fw-semibold text-decoration-none">
                                    {{ $sale->invoice_number }}
                                </a>
                            </td>
                            <td>{{ $sale->sold_at->format('M d, Y H:i') }}</td>
                            <td>{{ $sale->items->sum('quantity') }}</td>
                            <td><span class="badge {{ $sale->paymentMethodBadgeClass() }}">{{ $sale->paymentMethodLabel() }}</span></td>
                            <td class="text-end pe-3 fw-semibold">{{ auth()->user()->formatMoney($sale->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                {{ __('No sales yet.') }} <a href="{{ route('pos.index') }}">{{ __('Open POS') }}</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('revenueChart');
    if (!ctx) return;

    const currency = @json(auth()->user()->currencySymbol());
    const fmt = (value) => {
        const num = Number(value || 0);
        return currency === 'Rp'
            ? 'Rp ' + Math.round(num).toLocaleString('id-ID')
            : currency + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: @json(__('Revenue')),
                data: @json($chartRevenue),
                backgroundColor: 'rgba(79, 70, 229, 0.8)',
                borderColor: '#4338ca',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => fmt(context.raw)
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (value) => fmt(value)
                    }
                }
            }
        }
    });
});
</script>
@endpush
