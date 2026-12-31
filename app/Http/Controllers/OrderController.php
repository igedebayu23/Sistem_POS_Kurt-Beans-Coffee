<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $selectedDate = $validated['date'] ?? today()->toDateString();
        $orders = Order::with('user')
            ->withSum('items', 'quantity')
            ->whereDate('created_at', $selectedDate)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('orders.index', compact('orders', 'selectedDate'));
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'user']);

        return view('orders.show', compact('order'));
    }
}
