<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->where('user_id', auth()->id())
            ->withCount('items')
            ->latest('placed_at')
            ->latest('id')
            ->paginate(10);

        return view('storefront.orders.index', compact('orders'));
    }

    /**
     * Display one order belonging to the authenticated customer.
     */
    public function show(Order $order): View
    {
        abort_unless(
            (int) $order->user_id === (int) auth()->id(),
            404
        );

        $order->load([
            'items.product',
            'payments',
        ]);

        return view('storefront.orders.show', compact('order'));
    }
}
