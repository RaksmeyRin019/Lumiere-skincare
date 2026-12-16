<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderServiceInterface;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderServiceInterface $orderService;

    public function __construct(OrderServiceInterface $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Get authenticated user's order history.
     */
    public function index(Request $request)
    {
        $orders = $this->orderService->getOrdersByUser(
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved successfully.',
            'data' => $orders,
        ], 200);
    }

    /**
     * Get one order belonging to authenticated user.
     */
    public function show(Request $request, int $id)
    {
        $order = $this->orderService->getOrderByUser(
            $request->user()->id,
            $id
        );

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order details retrieved successfully.',
            'data' => $order,
        ], 200);
    }

    public function cancel(Request $request, int $id)
    {
        $order = $this->orderService->cancelOrder(
            $request->user()->id,
            $id
        );

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found or cannot be cancelled.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully.',
            'data' => $order,
        ], 200);
    }
}
