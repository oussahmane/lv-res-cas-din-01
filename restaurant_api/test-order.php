<?php

use App\Models\Product;
use Illuminate\Support\Facades\Http;

// Find a product
$product = Product::first();
if (!$product) {
    echo "No product found to test order.\n";
    exit(1);
}

$payload = [
    'customer_name' => 'CLI Test User',
    'customer_phone' => '0555123456',
    'latitude' => 36.75,
    'longitude' => 3.05,
    'items' => [
        ['product_id' => $product->id, 'quantity' => 1]
    ]
];

echo "Sending payload without address...\n";
$response = Http::post('http://localhost:8000/api/orders', $payload);

echo "Status: " . $response->status() . "\n";
echo "Response: " . $response->body() . "\n";
