<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockIn;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today();
        $startOfDay = $today->copy()->startOfDay();
        $endOfDay = $today->copy()->endOfDay();
        $todayOrders = Order::whereBetween('created_at', [$startOfDay, $endOfDay]);

        $todayRevenue = (float) (clone $todayOrders)->sum('total_amount');
        $cashRevenue = (float) (clone $todayOrders)->where('payment_method', 'cash')->sum('total_amount');
        $qrisRevenue = (float) (clone $todayOrders)->where('payment_method', 'qris')->sum('total_amount');
        $transactionCount = (clone $todayOrders)->count();
        $itemsSold = (int) OrderItem::whereHas('order', function ($query) use ($startOfDay, $endOfDay): void {
            $query->whereBetween('created_at', [$startOfDay, $endOfDay]);
        })->sum('quantity');
        $stockPurchaseTotal = (float) StockIn::whereDate('purchase_date', $today)->sum('purchase_cost');
        $netCashflow = $todayRevenue - $stockPurchaseTotal;
        $lowStockIngredients = Ingredient::whereColumn('current_stock', '<=', 'min_stock')
            ->orderBy('name')
            ->get();

        return view('dashboard', compact(
            'today',
            'todayRevenue',
            'cashRevenue',
            'qrisRevenue',
            'transactionCount',
            'itemsSold',
            'stockPurchaseTotal',
            'netCashflow',
            'lowStockIngredients',
        ));
    }
}
