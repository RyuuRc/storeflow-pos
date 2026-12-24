@extends('layouts.app')

@section('title', __('Sales Reports'))
@section('page-title', __('Sales Reports'))
@section('page-subtitle', __('Revenue performance, top products, and payment breakdowns'))

@section('content')
<div class="card card-sf mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-sm-4 col-md-3">
                <label for="start_date" class="form-label small text-muted mb-1">{{ __('Start Date') }}</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-sm-4 col-md-3">
                <label for="end_date" class="form-label small text-muted mb-1">{{ __('End Date') }}</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-sm-4 col-md-6 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-sm btn-sf-primary">
                    <i class="bi bi-funnel me-1"></i> {{ __('Apply Range') }}
                </button>
                <a href="{{ route('reports.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn btn-sm btn-outline-dark">
                    <i class="bi bi-printer me-1"></i> {{ __('Print Report') }}
                </a>
            </div>
        </form>
    </div>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card card-sf h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">{{ __('Total Revenue') }}</div>
                <div class="h4 fw-bold mb-0">{{ auth()->user()->formatMoney($totalRevenue) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-sf h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">{{ __('Total Discounts') }}</div>
                <div class="h4 fw-bold text-danger mb-0">{{ auth()->user()->formatMoney($totalDiscount) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-sf h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">{{ __('Transactions') }}</div>
                <div class="h4 fw-bold mb-0">{{ $transactionCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-sf h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">{{ __('Items Sold') }}</div>
                <div class="h4 fw-bold mb-0">{{ $totalItemsSold }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-lg-8">
        <div class="card card-sf h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>{{ __('Daily Revenue') }}</h2>
            </div>
            <div class="card-body">
                <canvas id="reportRevenueChart" height="130"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card card-sf h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-wallet2 me-2 text-primary"></i>{{ __('Payment Methods') }}</h2>
            </div>
            <div class="card-body">
                @foreach ($methodBreakdown as $row)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ __($row['label']) }}</div>
                            <div class="small text-muted">{{ $row['count'] }}</div>
                        </div>
                        <div class="fw-bold">{{ auth()->user()->formatMoney($row['total']) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="card card-sf">
    <div class="card-header bg-white py-3">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-trophy me-2 text-warning"></i>{{ __('Top-Selling Products') }}</h2>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">#</th>
                        <th>{{ __('Product') }}</th>
                        <th class="text-center">{{ __('Qty Sold') }}</th>
                        <th class="text-end pe-3">{{ __('Revenue') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topProducts as $row)
                        <tr>
                            <td class="ps-3 text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $row['product_name'] }}</td>
                            <td class="text-center">{{ $row['quantity'] }}</td>
                            <td class="text-end pe-3 fw-semibold">{{ auth()->user()->formatMoney($row['subtotal']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">{{ __('No product sales in this date range.') }}</td>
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
    const ctx = document.getElementById('reportRevenueChart');
    if (!ctx) return;

    const currency = @json(auth()->user()->currencySymbol());
    const fmt = (value) => {
        const num = Number(value || 0);
        return currency === 'Rp'
            ? 'Rp ' + Math.round(num).toLocaleString('id-ID')
            : currency + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: @json(__('Revenue')),
                data: @json($chartRevenue),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.12)',
                fill: true,
                tension: 0.3,
                pointRadius: 3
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
