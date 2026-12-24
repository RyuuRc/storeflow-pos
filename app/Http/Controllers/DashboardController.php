<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $todayStart = today()->startOfDay();
        $todayEnd = today()->endOfDay();
        $monthStart = today()->startOfMonth()->startOfDay();
        $monthEnd = today()->endOfMonth()->endOfDay();

        $todaySales = Sale::query()
            ->ownedBy($user)
            ->whereBetween('sold_at', [$todayStart, $todayEnd])
            ->get(['total']);

        $todayRevenue = (float) $todaySales->sum('total');
        $todayTransactions = $todaySales->count();

        $monthRevenue = (float) Sale::query()
            ->ownedBy($user)
            ->whereBetween('sold_at', [$monthStart, $monthEnd])
            ->sum('total');

        $activeProductsCount = Product::query()
            ->ownedBy($user)
            ->where('is_active', true)
            ->count();

        $lowStockCount = Product::query()
            ->ownedBy($user)
            ->lowStock()
            ->count();

        $outOfStockCount = Product::query()
            ->ownedBy($user)
            ->outOfStock()
            ->count();

        $alertProducts = Product::query()
            ->ownedBy($user)
            ->with('category')
            ->where('is_active', true)
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->orderBy('stock')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $recentSales = Sale::query()
            ->ownedBy($user)
            ->with('items')
            ->latest('sold_at')
            ->limit(6)
            ->get();

        $trendStart = today()->subDays(6)->startOfDay();
        $trendEnd = today()->endOfDay();
        $trendRows = Sale::query()
            ->ownedBy($user)
            ->whereBetween('sold_at', [$trendStart, $trendEnd])
            ->get(['sold_at', 'total'])
            ->groupBy(fn (Sale $sale): string => $sale->sold_at->toDateString());

        $chartLabels = [];
        $chartRevenue = [];

        foreach (CarbonPeriod::create($trendStart, '1 day', $trendEnd) as $date) {
            $key = $date->toDateString();
            $daySales = $trendRows->get($key, collect());

            $chartLabels[] = $date->format('M d');
            $chartRevenue[] = round((float) $daySales->sum('total'), 2);
        }

        return view('dashboard.index', compact(
            'todayRevenue',
            'todayTransactions',
            'monthRevenue',
            'activeProductsCount',
            'lowStockCount',
            'outOfStockCount',
            'alertProducts',
            'recentSales',
            'chartLabels',
            'chartRevenue',
        ));
    }
}
