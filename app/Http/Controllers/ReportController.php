<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        return view('reports.index', $this->buildReportData($request));
    }

    public function print(Request $request): View
    {
        return view('reports.print', $this->buildReportData($request));
    }

    /**
     * @return array<string, mixed>
     */
    private function buildReportData(Request $request): array
    {
        $user = $request->user();

        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? today()->startOfMonth()->toDateString();
        $endDate = $validated['end_date'] ?? today()->toDateString();

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $sales = Sale::query()
            ->ownedBy($user)
            ->with('items')
            ->whereBetween('sold_at', [$start, $end])
            ->orderByDesc('sold_at')
            ->get();

        $totalRevenue = (float) $sales->sum('total');
        $totalSubtotal = (float) $sales->sum('subtotal');
        $totalDiscount = (float) $sales->sum('discount');
        $transactionCount = $sales->count();

        $itemRows = SaleItem::query()
            ->whereHas('sale', function ($query) use ($user, $start, $end): void {
                $query->where('user_id', $user->id)
                    ->whereBetween('sold_at', [$start, $end]);
            })
            ->get();

        $totalItemsSold = (int) $itemRows->sum('quantity');

        $topProducts = $itemRows
            ->groupBy('product_name')
            ->map(function ($rows, string $name): array {
                return [
                    'product_name' => $name,
                    'quantity' => (int) $rows->sum('quantity'),
                    'subtotal' => (float) $rows->sum('subtotal'),
                ];
            })
            ->sortByDesc('quantity')
            ->values();

        $groupedDaily = $sales->groupBy(fn (Sale $sale): string => $sale->sold_at->toDateString());
        $chartLabels = [];
        $chartRevenue = [];

        foreach (CarbonPeriod::create($start->copy()->startOfDay(), '1 day', $end->copy()->startOfDay()) as $date) {
            $key = $date->toDateString();
            $dayRows = $groupedDaily->get($key, collect());
            $chartLabels[] = $date->format('M d');
            $chartRevenue[] = round((float) $dayRows->sum('total'), 2);
        }

        $methodBreakdown = [
            'cash' => [
                'label' => 'Cash',
                'count' => $sales->where('payment_method', 'cash')->count(),
                'total' => (float) $sales->where('payment_method', 'cash')->sum('total'),
            ],
            'card' => [
                'label' => 'Card',
                'count' => $sales->where('payment_method', 'card')->count(),
                'total' => (float) $sales->where('payment_method', 'card')->sum('total'),
            ],
            'digital' => [
                'label' => 'QR / E-Wallet',
                'count' => $sales->where('payment_method', 'digital')->count(),
                'total' => (float) $sales->where('payment_method', 'digital')->sum('total'),
            ],
        ];

        return compact(
            'startDate',
            'endDate',
            'sales',
            'totalRevenue',
            'totalSubtotal',
            'totalDiscount',
            'transactionCount',
            'totalItemsSold',
            'topProducts',
            'chartLabels',
            'chartRevenue',
            'methodBreakdown',
        );
    }
}
