<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $paymentMethod = (string) $request->input('payment_method', '');

        $sales = Sale::query()
            ->ownedBy($user)
            ->with('items')
            ->when($startDate, function ($query) use ($startDate): void {
                $query->where('sold_at', '>=', Carbon::parse($startDate)->startOfDay());
            })
            ->when($endDate, function ($query) use ($endDate): void {
                $query->where('sold_at', '<=', Carbon::parse($endDate)->endOfDay());
            })
            ->when(in_array($paymentMethod, ['cash', 'card', 'digital'], true), function ($query) use ($paymentMethod): void {
                $query->where('payment_method', $paymentMethod);
            })
            ->latest('sold_at')
            ->paginate(15)
            ->withQueryString();

        return view('sales.index', compact('sales', 'startDate', 'endDate', 'paymentMethod'));
    }

    public function show(Request $request, Sale $sale): View
    {
        abort_if($sale->user_id !== $request->user()->id, 403);

        $sale->load('items.product');

        return view('sales.show', compact('sale'));
    }

    public function receipt(Request $request, Sale $sale): View
    {
        abort_if($sale->user_id !== $request->user()->id, 403);

        $sale->load('items');

        return view('sales.receipt', compact('sale'));
    }
}
