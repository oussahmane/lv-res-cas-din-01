<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index()
    {
        return OrderResource::collection(Order::with(['customer', 'orderItems.product'])->latest()->get());
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        return new OrderResource($order->load(['customer', 'orderItems.product']));
    }

    /**
     * Update the status of an order.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,preparing,ready,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return new OrderResource($order->load(['customer', 'orderItems.product']));
    }

    /**
     * Remove the specified order.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(['message' => 'Order deleted successfully']);
    }
}
