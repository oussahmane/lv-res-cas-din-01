<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'phone' => ['nullable', 'regex:/^(05|06|07)[0-9]{8}$/'],
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => ['nullable', 'regex:/^(05|06|07)[0-9]{8}$/'],
            'customer_address' => 'nullable|string',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Priority Logic: Use new fields if provided, otherwise fallback to old ones
        $name = $request->input('name', $request->customer_name);
        $phone = $request->input('phone', $request->customer_phone);
        $address = $request->input('address', $request->customer_address);
        
        // Ensure name and phone are present
        if (!$name || !$phone) {
            return response()->json(['message' => 'The name and phone fields are required.'], 422);
        }

        // Ensure either address or location (lat/lng) is present
        if (empty($address) && (!$request->latitude || !$request->longitude)) {
            return response()->json(['message' => 'Veuillez fournir une adresse ou sélectionner un emplacement sur la carte.'], 422);
        }

        return DB::transaction(function () use ($request, $name, $phone, $address) {
            // Normalize address for DB (ensure it's not empty string if we want null, or vice versa)
            $dbAddress = !empty($address) ? $address : 'Localisation GPS';

            // 1. Create/Get Customer
            $customer = Customer::create([
                'name' => $name,
                'phone' => $phone,
                'address' => $dbAddress,
            ]);

            // 2. Create Order with delivery location
            $order = Order::create([
                'customer_id' => $customer->id,
                'total_price' => 0,
                'status' => 'pending',
                'payment_method' => 'cash_on_delivery',
                'address' => $address, // Keeping original address value for order (nullable)
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            $totalPrice = 0;

            // 3. Create Order Items
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $price = $product->price * $item['quantity'];
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);

                $totalPrice += $price;
            }

            // 4. Update Order Total
            $order->update(['total_price' => $totalPrice]);

            return new OrderResource($order->load(['customer', 'orderItems.product']));
        });
    }
}
